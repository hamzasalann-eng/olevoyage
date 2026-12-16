(function($) {
    "use strict";
	$( "#mySlider" ).slider({
		range: true,
		min: 900,
		max: 12000,
		
		values: [ 900, 8000 ],
		slide: function( event, ui ) {
			$( "#price" ).val(  ui.values[ 0 ]+" DH- " +  ui.values[ 1 ] + " DH"  );
			$( "#val1" ).val(ui.values[ 0 ])
			$( "#val2" ).val(ui.values[ 1 ])
		}
	});
	console.log($( "#mySlider" ).slider( "values", 0 ));

	$( "#price" ).val(  $( "#mySlider" ).slider( "values", 0 ) +" DH - " +
			    + $( "#mySlider" ).slider( "values", 1 )+" DH" );

			   
			   $( "#val1" ).val($( "#mySlider" ).slider( "values", 0 )),
			   $( "#val2" ).val($( "#mySlider" ).slider( "values", 1 ));

			   

			  
			   

})(jQuery);