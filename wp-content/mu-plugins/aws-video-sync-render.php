<?php
/**
 * Plugin Name: AWS Video Sync & Auto Render (MU)
 * Description: Sync MP4s from S3 into WordPress posts and render exactly one <video> player on single posts. Backward compatible with legacy [aws_video] posts.
 * Author: Buddy + Sriram
 * Version: 1.2.0
 */

if (!defined('ABSPATH')) exit;

require_once ABSPATH . 'vendor/autoload.php'; // AWS SDK at WP root (composer require aws/aws-sdk-php)

use Aws\S3\S3Client;

// --- Config ---
const AWS_VS_BUCKET   = 'output-create-bucket';
const AWS_VS_PREFIX   = '';              // e.g. 'converted/'
const AWS_VS_REGION   = 'ap-south-1';
const AWS_VS_EXPIRY   = '+12 hours';
const AWS_VS_META_KEY = '_aws_vs_s3_key';

// --- Helpers ---
/**
 * Build a presigned URL for a given S3 key.
 */
function aws_vs_presigned_url(string $key): string {
    try {
        $s3 = new S3Client([
            'version' => 'latest',
            'region'  => AWS_VS_REGION,
        ]);

        $cmd = $s3->getCommand('GetObject', [
            'Bucket' => AWS_VS_BUCKET,
            'Key'    => $key,
        ]);

        $request = $s3->createPresignedRequest($cmd, AWS_VS_EXPIRY);
        return (string) $request->getUri();
    } catch (\Throwable $e) {
        error_log('[AWS Video] Failed to presign URL for key '.$key.': '.$e->getMessage());
        return '';
    }
}

/**
 * Build the HTML markup for the video figure (single <video>).
 */
function aws_vs_render_markup(int $post_id): string {
    $key = get_post_meta($post_id, AWS_VS_META_KEY, true);
    if (!$key) return '';

    $url = aws_vs_presigned_url($key);
    if (!$url) return '';

    $title = esc_html(get_the_title($post_id));

    // Single <video> element (matching your original approach).
    $html  = '<figure class="wp-block-video">';
    $html .= '<video controls preload="metadata" style="width:100%;max-height:70vh;" src="'.esc_url($url).'" type="video/mp4"></video>';
    $html .= '<figcaption>'.$title.'</figcaption>';
    $html .= '</figure>';

    return $html;
}

/**
 * Minimal shortcode handler for legacy posts ONLY.
 * - If an old post still contains [aws_video], this will render the player.
 * - New posts don't need or use the shortcode.
 * Keeping this ensures old posts play "like before".
 */
add_shortcode('aws_video', function ($atts = []) {
    if (!is_singular()) return '';
    $post_id = get_the_ID();
    return aws_vs_render_markup($post_id);
});

// --- Content filter #1: Early pass to replace raw shortcode text if present (even if theme skipped do_shortcode) ---
add_filter('the_content', function ($content) {
    if (!is_singular('post')) return $content;

    $post_id = get_the_ID();
    if (!$post_id) return $content;

    // Replace all [aws_video ...] tokens with actual markup (backward compat).
    if (stripos($content, '[aws_video') !== false) {
        $markup = aws_vs_render_markup($post_id);
        if ($markup) {
            // Replace any variant [aws_video] or [aws_video any-attrs]
            $content = preg_replace('/\[aws_video(?:\s+[^\]]*)?\]/i', $markup, $content);
        } else {
            // On failure, at least remove token so raw text doesn't show
            $content = preg_replace('/\[aws_video(?:\s+[^\]]*)?\]/i', '', $content);
        }
    }

    return $content;
}, 9);

// --- Content filter #2: Auto-inject once if needed (runs after shortcodes) ---
/**
 * Rules (priority 20):
 *  - If content already contains a <video>, do nothing (avoid duplicates).
 *  - Else if post has the S3 key meta, inject ONE player at the top.
 */
add_filter('the_content', function ($content) {
    if (!is_singular('post')) return $content;

    // If a <video> is already present (from shortcode or manual), do not add another.
    if (stripos($content, '<video') !== false) return $content;

    $post_id = get_the_ID();
    if (!$post_id) return $content;

    $key = get_post_meta($post_id, AWS_VS_META_KEY, true);
    if (!$key) return $content;

    $video_html = aws_vs_render_markup($post_id);
    if (!$video_html) return $content;

    return $video_html . $content;
}, 20);

// --- Sync class (Tools page, Cron, and importer) ---
class AWS_Video_Sync_OneFile {
    /** @var S3Client */
    private $s3;

    public function __construct() {
        $this->s3 = new S3Client([
            'version' => 'latest',
            'region'  => AWS_VS_REGION,
        ]);

        // Tools menu + manual sync
        add_action('admin_menu', function () {
            add_management_page('AWS Video Sync', 'AWS Video Sync', 'manage_options', 'aws-video-sync', [$this, 'admin_page']);
        });

        // Quick sync when an admin visits (no 2-min wait)
        add_action('admin_init', function () {
            $last = (int) get_transient('aws_vs_last_admin_sync');
            if (time() - $last > 60) {
                $this->sync(false); // quiet log
                set_transient('aws_vs_last_admin_sync', time(), 60);
            }
        });

        // WP‑Cron every 2 minutes (background)
        add_filter('cron_schedules', function ($s) {
            $s['every_2_minutes'] = ['interval' => 120, 'display' => 'Every 2 Minutes'];
            return $s;
        });
        add_action('aws_vs_cron', [$this, 'sync']);
        if (!wp_next_scheduled('aws_vs_cron')) {
            wp_schedule_event(time() + 60, 'every_2_minutes', 'aws_vs_cron');
        }

        error_log('[AWS Video Sync] Loaded. Bucket='.AWS_VS_BUCKET.' Prefix='.AWS_VS_PREFIX.' Region='.AWS_VS_REGION);
    }

    public function admin_page() {
        if (!current_user_can('manage_options')) return;

        if (isset($_POST['aws_vs_sync']) && check_admin_referer('aws_vs_sync_now')) {
            $count = $this->sync();
            echo '<div class="updated notice"><p>Synced '.$count.' video(s). Check <code>wp-content/debug.log</code> for details.</p></div>';
        }

        echo '<div class="wrap"><h1>AWS Video Sync</h1>';
        echo '<p>Bucket: <code>'.esc_html(AWS_VS_BUCKET).'</code> Prefix: <code>'.esc_html(AWS_VS_PREFIX).'</code> Region: <code>'.esc_html(AWS_VS_REGION).'</code></p>';
        echo '<form method="post">';
        wp_nonce_field('aws_vs_sync_now');
        echo '<p><button class="button button-primary" name="aws_vs_sync" value="1">Sync Now</button></p>';
        echo '</form></div>';
    }

    /**
     * Core sync routine. Returns number of posts created.
     * @param bool $verboseLog
     */
    public function sync($verboseLog = true): int {
        $created = 0;
        if ($verboseLog) error_log('[AWS Video Sync] START sync');

        try {
            $args = ['Bucket' => AWS_VS_BUCKET];
            if (AWS_VS_PREFIX !== '') $args['Prefix'] = AWS_VS_PREFIX;

            $isTruncated = true;
            $token = null;
            $seen = 0;

            while ($isTruncated) {
                if ($token) $args['ContinuationToken'] = $token;

                $resp = $this->s3->listObjectsV2($args);

                if (!empty($resp['Contents'])) {
                    foreach ($resp['Contents'] as $obj) {
                        $key = $obj['Key']; $seen++;

                        // ends-with .mp4 (case-insensitive)
                        $lower = strtolower($key);
                        if (substr($lower, -4) !== '.mp4') continue;

                        // skip if this exact S3 key already imported
                        $existing = $this->find_post_by_s3_key($key);
                        if ($existing) {
                            if ($verboseLog) error_log("[AWS Video Sync] Skip already imported: {$key} (post #{$existing})");
                            continue;
                        }

                        // Human title from filename (not used for de-dupe)
                        $base  = pathinfo($key, PATHINFO_FILENAME);
                        $title = ucwords(str_replace(['-', '_'], ' ', $base));

                        // Create the post WITHOUT shortcode; content left empty for auto-render
                        $post_id = wp_insert_post([
                            'post_title'   => $title,
                            'post_status'  => 'publish',
                            'post_type'    => 'post',
                            'post_content' => '', // no shortcode in new posts
                        ], true);

                        if (!is_wp_error($post_id)) {
                            // Save the S3 key so we never import this object again
                            update_post_meta($post_id, AWS_VS_META_KEY, $key);
                            $created++;
                            if ($verboseLog) error_log("[AWS Video Sync] Created post #{$post_id} for {$key}");
                        } else {
                            if ($verboseLog) error_log("[AWS Video Sync] ERROR creating post for {$key}: ".$post_id->get_error_message());
                        }
                    }
                }

                $isTruncated = !empty($resp['IsTruncated']);
                $token = $isTruncated ? ($resp['NextContinuationToken'] ?? null) : null;
            }

            if ($verboseLog) error_log("[AWS Video Sync] DONE Seen={$seen}, Created={$created}");
        } catch (\Throwable $e) {
            error_log('[AWS Video Sync] EXCEPTION: '.$e->getMessage()."\n".$e->getTraceAsString());
        }

        return $created;
    }

    private function find_post_by_s3_key(string $key) {
        $q = new \WP_Query([
            'post_type'      => 'post',
            'meta_key'       => AWS_VS_META_KEY,
            'meta_value'     => $key,
            'fields'         => 'ids',
            'posts_per_page' => 1,
        ]);
        return !empty($q->posts) ? (int) $q->posts[0] : 0;
    }
}

new AWS_Video_Sync_OneFile();
