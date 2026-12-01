$('.tabs [data-tab-title]').click(function (e) {
    e.preventDefault();
    var title = $(this).data('tab-title');
    var tabsContainer = $(this).closest('.tabs');
    tabsContainer.find('[data-tab-title]').removeClass('active');
    tabsContainer.find('[data-tab-body]').removeClass('active');
    tabsContainer.find('[data-tab-title='+title+']').addClass('active');
    tabsContainer.find('[data-tab-body='+title+']').addClass('active');
});


$('.acc-title').click(function () {
    $(this).toggleClass('open');
    $(this).next('.acc-body').slideToggle();
});
