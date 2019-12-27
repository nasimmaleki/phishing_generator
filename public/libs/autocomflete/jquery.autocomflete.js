(function($){
    var Autocomflete = function(wrapper, options){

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
            search($(this).val());
        });
        list.append(input);

        var suggestions = $('<ul class="suggestions"></ul>');
        wrapper.append(suggestions);

        var addItem = function (item) {
            items.push(item);
            var listItem = $('<li class="item"><span class="name">' + item + '</span></li>');
            var deleteButton = $('<a href="#">x</a>');
            deleteButton.click(function (e) {
                $(this).parent().remove();
                input.focus();
                return false;
            });

            listItem.append(deleteButton,$('<input type="hidden" name="' + options.inputName + '[]" value="' + item + '">'));
            listItem.insertBefore(input);
        };

        var addItems = function(items){
            items.forEach(addItem);
        };

        var search = function (query) {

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
                data.unshift(query);
                data.forEach(function (item) {
                    var suggestion = $('<li>' + item + '</li>');
                    var $item = item;
                    suggestion.click(function (e) {
                        addItem($item);
                        suggestions.hide();
                        input.val('');
                        input.focus();
                    });
                    suggestions.append(suggestion);
                });
            });
        };

        addItems(options.items);
        
    };

    $.fn.autocomflete = function(options){
        return this.each(function(){
            var wrapper = $(this);
            var autocomplete = new Autocomflete(wrapper, options);
            wrapper.data('autocomflete', autocomplete);
            return wrapper;
        });
    };

})(jQuery);