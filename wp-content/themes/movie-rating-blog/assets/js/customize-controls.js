( function( api ) {

	// Extends our custom "movie-rating-blog" section.
	api.sectionConstructor['movie-rating-blog'] = api.Section.extend( {

		// No events for this type of section.
		attachEvents: function () {},

		// Always make the section active.
		isContextuallyActive: function () {
			return true;
		}
	} );

} )( wp.customize );