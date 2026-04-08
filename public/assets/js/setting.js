$(document).ready(function()
{
    // theme-layout
    $("input[type='radio'][name='theme-layout']").change(function() 
    {
        var name = "theme";
        var value = $(this).attr("id").replace("-layout", "");
        save_setting(name, value);
    });

    // direction-l
    $("input[type='radio'][name='direction-l']").change(function() 
    {
        var name = "direction";
        var value = $(this).attr("id").replace("-layout", "");
        save_setting(name, value);
    });

    // color-theme-layout
    $("input[type='radio'][name='color-theme-layout']").change(function() 
    {
        var name = "color_theme";
        var value = $(this).attr("id");
        save_setting(name, value);
    });

    // page-layout
    $("input[type='radio'][name='page-layout']").change(function() 
    {
        var name = "layout";
        var value = $(this).attr("id").replace("-layout", "");
        save_setting(name, value);
    });

    // layout
    $("input[type='radio'][name='layout']").change(function() 
    {
        var name = "boxed_layout";
        var value = $(this).attr("id");
        value = value == "boxed-layout" ? "true" : "false";
        save_setting(name, value);
    });

    // sidebar-type
    $("input[type='radio'][name='sidebar-type']").change(function() 
    {
        var name = "sidebar_type";
        var value = $(this).attr("id").replace("full-sidebar", "full");
        save_setting(name, value);
    });

    // card-layout
    $("input[type='radio'][name='card-layout']").change(function() 
    {
        var name = "card_border";
        var value = $(this).attr("id");
        value = value == "card-with-border" ? "true" : "false";
        save_setting(name, value);
    });
});