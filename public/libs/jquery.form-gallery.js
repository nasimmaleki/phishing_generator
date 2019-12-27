(function($){
    var FormGallery = function(wrapper, options){

        var _this = this;

        var defaults = {
            name: 'image',
            items: []
        };
        options = $.extend(defaults,options);

        wrapper.addClass('form-gallery');

        var container = $('<div class="row" ></div>');

        wrapper.append(container);
        var i;


        var elementOfItem = function(item){
            var element;
            if(!(element = item.element)) {


                element = $('<div class="col-sm-3 col-md-2">' +
                    '<div class="thumbnail">' +
                    '<img src="' + (item.url  || '') + '" >' +
                    '<span style="inline-block">' + item.photographer + '</span><div class="caption">' +
                    '<p><a href="#" class="btn btn-danger" role="button">Delete</a></p>' +
                    '</div>' +
                    '</div>' +
                    '<input type="hidden" name="' + options.name + '[]" value="' + (item.id || '') + '">' +
                    '</div>');
                item.element = element;


                element.find('a').click(function () {
                    element.remove();
                    return false;
                });
            }
            return element;

        };

        var inputPhotographerElement = $('<input type="text" name="photographer" id="photographer" class="form-control">');
        var inputFileElement = $('<input type="file" class="btn btn-file" multiple>');
        var submitButtonElement = $('<a href="#" class="btn btn-default" role="button">Add</a>');
        submitButtonElement.on('click', function (e) {
            for(i =0 ; i< inputFileElement[0].files.length; ++i){
                var item = {};
                var file = inputFileElement[0].files[i];
                var formData = new FormData();
                formData.append('file', file);
                formData.append('photographer', inputPhotographerElement[0].value);
                var element = elementOfItem(item);
                element.addClass('loading');
                container.append(element);
                (function (item) {

                    $.ajax({
                        url: '/admin/photos',
                        method: 'POST',
                        data: formData,
                        dataType: 'json',
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-XSRF-TOKEN': decodeURIComponent(/XSRF-Token=([^;]*)/ig.exec(document.cookie)[1])
                        }
                    }).done(function (data) {
                        item.element.find('input').val(data.id);
                        item.element.find('img').prop('src',data.url);
                        item.element.find('span').html(data.photographer);
                        item.element.removeClass('loading');
                    }).fail(function () {
                        item.element.removeClass('loading').addClass('error');
                    });



                })(item);
            }
        });

        var myElem = $('<div class="form-group" style="border: 1px solid #ddd;border-radius: 4px;padding: 10px;"></div>');
        myElem.append($('<lable class="control-label" for="Photographer">Photographer</lable>'));
        myElem.append(inputPhotographerElement);
        myElem.append(inputFileElement);
        myElem.append(submitButtonElement);
        wrapper.append($('<div class="form-group"><label class="control-label" for="Add Photo">Add Photo</label></div>').append(myElem));


        for(i =0; i< options.items.length; ++i){
            var itemElement = elementOfItem(options.items[i]);
            container.append(itemElement);
        }


    };

    $.fn.formGallery = function(options){
        return this.each(function(){
            var wrapper = $(this);
            var formgallery = new FormGallery(wrapper, options);
            wrapper.data('formGallery', formgallery);
            return wrapper;
        });
    };

})(jQuery);