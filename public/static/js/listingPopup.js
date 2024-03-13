
$(document).on("click",".model-close", function(e) {
    $('.modal').removeClass("in");
    $('.modal').css("display", "none");
    $('.backdrop-overlay').addClass('hide');
    $('body').removeClass('modal-open');
});
$(document).mouseup(function(e)  {
    let container = $(".modal-dialog");
    if (!container.is(e.target) && container.has(e.target).length === 0)
    {
        $('.modal').removeClass("in");
        $('.modal').css("display", "none");
        $('.backdrop-overlay').addClass('hide');
        $('body').removeClass('modal-open');
    }
});
$(document).on('click', '.show-all-location', function () {
    $(this).parents('.profile-locations').removeClass('short');
});
$(document).on('click', '.show-less-location', function () {
    $(this).parents('.profile-locations').addClass('short');
});
$(document).on("click", ".firm-layer-tab .collapse", function (k) {
    if ($(window).width() <= 767)
    {
        k.preventDefault();
        if($(this).parents("section").hasClass('open'))
        {
            $(this).parents("section").removeClass('open');
        }
        else
        {
            $('section').removeClass('open');
            $(this).parents("section").addClass('open');
        }
        return false
    }
});
