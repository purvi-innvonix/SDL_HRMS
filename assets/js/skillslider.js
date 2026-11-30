function getTheColor( colorVal ) { /** get rating values color */
    var myColor;
    if(colorVal <= 2){
        myColor = "#ff2400";
    }else if(colorVal > 2 && colorVal <= 3.5){
        myColor = "orange";
    }else{
        myColor = "#80c904";
    }
    return myColor;
}

function refreshSwatch() { /** slider value change to call this function and set value */
    var getEleId = $( this ).attr("id");
    getEleId = getEleId.split("-");
    var eleId = getEleId[1];
    coloredSlider = $( this ).slider( "value" );

    myColor = getTheColor( coloredSlider );
	$( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "background-color", myColor );
    $( "#coloredSlider-"+eleId+" .ui-state-default, #coloredSlider-"+eleId+" .ui-widget-content .ui-state-default" ).css( "background-color", myColor );

    if(skillArrayContain){
        $.each(skillArrayContain, function(i, item) {
            eleId = item.ratingId;
            coloredSlider = item.ratingIndex;
            myColor = getTheColor( coloredSlider );
            
            if(coloredSlider == 0){
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "background-color", myColor );
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "width", "0%" );
                $("#coloredSlider-"+eleId+" .ui-slider-handle").css( "left", "0%" );
                $( "#coloredSlider-"+eleId+" .ui-state-default, #coloredSlider-"+eleId+" .ui-widget-content .ui-state-default" ).css( "background-color", myColor );
            } else if (coloredSlider == 0.5) {
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "background-color", myColor );
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "width", "10%" );
                $("#coloredSlider-"+eleId+" .ui-slider-handle").css( "left", "10%" );
                $( "#coloredSlider-"+eleId+" .ui-state-default, #coloredSlider-"+eleId+" .ui-widget-content .ui-state-default" ).css( "background-color", myColor );
            } else if (coloredSlider == 1) {
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "background-color", myColor );
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "width", "20%" );
                $("#coloredSlider-"+eleId+" .ui-slider-handle").css( "left", "20%" );
                $( "#coloredSlider-"+eleId+" .ui-state-default, #coloredSlider-"+eleId+" .ui-widget-content .ui-state-default" ).css( "background-color", myColor );
            }else if (coloredSlider == 1.5) {
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "background-color", myColor );
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "width", "30%" );
                $("#coloredSlider-"+eleId+" .ui-slider-handle").css( "left", "30%" );
                $( "#coloredSlider-"+eleId+" .ui-state-default, #coloredSlider-"+eleId+" .ui-widget-content .ui-state-default" ).css( "background-color", myColor );
            }else if (coloredSlider == 2) {
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "background-color", myColor );
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "width", "40%" );
                $("#coloredSlider-"+eleId+" .ui-slider-handle").css( "left", "40%" );
                $( "#coloredSlider-"+eleId+" .ui-state-default, #coloredSlider-"+eleId+" .ui-widget-content .ui-state-default" ).css( "background-color", myColor );

            }else if (coloredSlider == 2.5) {
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "background-color", myColor );
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "width", "50%" );
                $("#coloredSlider-"+eleId+" .ui-slider-handle").css( "left", "50%" );
                $( "#coloredSlider-"+eleId+" .ui-state-default, #coloredSlider-"+eleId+" .ui-widget-content .ui-state-default" ).css( "background-color", myColor );

            }else if (coloredSlider == 3) {
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "background-color", myColor );
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "width", "60%" );
                $("#coloredSlider-"+eleId+" .ui-slider-handle").css( "left", "60%" );
                $( "#coloredSlider-"+eleId+" .ui-state-default, #coloredSlider-"+eleId+" .ui-widget-content .ui-state-default" ).css( "background-color", myColor );

            }else if (coloredSlider == 3.5) {
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "background-color", myColor );
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "width", "70%" );
                $("#coloredSlider-"+eleId+" .ui-slider-handle").css( "left", "70%" );
                $( "#coloredSlider-"+eleId+" .ui-state-default, #coloredSlider-"+eleId+" .ui-widget-content .ui-state-default" ).css( "background-color", myColor );

            }else if (coloredSlider == 4) {
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "background-color", myColor );
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "width", "80%" );
                $("#coloredSlider-"+eleId+" .ui-slider-handle").css( "left", "80%" );
                $( "#coloredSlider-"+eleId+" .ui-state-default, #coloredSlider-"+eleId+" .ui-widget-content .ui-state-default" ).css( "background-color", myColor );
            }else if (coloredSlider == 4.5) {
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "background-color", myColor );
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "width", "90%" );
                $("#coloredSlider-"+eleId+" .ui-slider-handle").css( "left", "90%" );
                $( "#coloredSlider-"+eleId+" .ui-state-default, #coloredSlider-"+eleId+" .ui-widget-content .ui-state-default" ).css( "background-color", myColor );
            }else {
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "background-color", myColor );
                $( "#coloredSlider-"+eleId+" .ui-slider-range" ).css( "width", "100%" );
                $("#coloredSlider-"+eleId+" .ui-slider-handle").css( "left", "100%" );
                $( "#coloredSlider-"+eleId+" .ui-state-default, #coloredSlider-"+eleId+" .ui-widget-content .ui-state-default" ).css( "background-color", myColor );
            }
        }); 
    }
}