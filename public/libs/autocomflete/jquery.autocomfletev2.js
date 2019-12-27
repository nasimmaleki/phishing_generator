(function($){
    var Autocomnlete = function(wrapper, options){

        var items = [];

        var defaults = {
            delay: 1000,
            ajax: '/',
            items: []
        };
        options = $.extend(defaults,options);

        wrapper.addClass('autocomflete');

        var list =$('<ul class="items"></ul>');
        wrapper.append(list);

        var input = $('<input type="text" class="serach">');
        input.keyup(function (e) {
            clearTimeout(search);
            setTimeout(search, 500);
        });
        list.append(input);

        var suggestions = $('<ul class="suggestions"></ul>');
        wrapper.append(suggestions);

        var addItem = function (item) {
            items.push({
                key: item.key,
                value: item.value
            });
            var listItem = $('<li class="item"><span class="name">' + item.value + '</span></li>');
            var deleteButton = $('<a href="#">x</a>');
            deleteButton.click(function (e) {
                $(this).parent().remove();
                input.focus();
                return false;
            });

            listItem.append(deleteButton,$('<input type="hidden" name="' + options.inputName + '[]" value="' + item.key + '">'));
            listItem.insertBefore(input);
        };

        var addItems = function(items){
            items.forEach(addItem);
        };

        var search = function () {
            var query = input.val();
            $.ajax({
                url: options.ajax,
                method: 'GET',
                dataType: 'json',
                data:{
                    query: query
                }
            }).done(function (data) {

                suggestions.children().remove();
                suggestions.show();
                data.forEach(function (item) {
                    var suggestion = $('<a href="#">' + item.value + '</a>');
                    var $item = item;
                    suggestion.click(function (e) {
                        addItem($item);
                        suggestions.hide();
                        input.val('');
                        input.focus();
                        return false;
                    });
                    suggestions.append($('<li>').append(suggestion));
                });
            });
        };

        addItems(options.items);

    };

    $.fn.autocomnlete = function(options){
        return this.each(function(){
            var wrapper = $(this);
            var autocomplete = new Autocomnlete(wrapper, options);
            wrapper.data('autocomnlete', autocomplete);
            return wrapper;
        });
    };

})(jQuery);