$(document).ready(function () {

    $("body").hide().fadeIn(1500);

    $(".btn-details").click(function () {

        const details = $(this).siblings(".details");

        if (details.is(":hidden")) {
           details.slideDown(1000);

            $(this).text("Hide Details");

            $(this).css({
                background: "crimson"
                
            });
            $(this).css({
                color: "white"
                
            });
            
        } 
        else {

            
            details.slideUp(500);

            $(this).text("Show Details");

            $(this).css({
                background: "#00b894"
            });
             $(this).css({
                color:"black"
            });


        }

    });

});