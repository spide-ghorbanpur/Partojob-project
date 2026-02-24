//==============start tinymc
tinymce.init({ selector:'.tinymc',

    font_defaultLabel: 'Tahoma',
    height: 300,
    plugins: [
        "advlist autolink autosave link image code lists charmap print preview hr anchor pagebreak spellchecker",
        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking ",
        "table textcolor"
    ],
    toolbar1: "bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | styleselect formatselect fontselect fontsizeselect",
    toolbar2: "table | bullist numlist | outdent indent blockquote | undo redo | link unlink anchor image media code | undo redo  | forecolor backcolor",

    fontsize_formats:
        "8pt 9pt 10pt 11pt 12pt 13pt 14pt 15pt 16pt 17pt 18pt 19pt 20pt 21pt 22pt 23pt 24pt 25pt 26pt 27pt 28pt 29pt 30pt 31pt 32pt 36pt 40pt 48pt 60pt 72pt 96pt",
    menubar: false,
    relative_urls : false,
    remove_script_host : false,
    convert_urls : true,
    toolbar_items_size: 'small',
    images_upload_handler: example_image_upload_handler,
    style_formats: [{
        title: 'Bold text',
        inline: 'b'
    }, {
        title: 'Red text',
        inline: 'span',
        styles: {
            color: '#ff0000'
        }
    }, {
        title: 'Red header',
        block: 'h1',
        styles: {
            color: '#ff0000'
        }
    }, {
        title: 'Example 1',
        inline: 'span',
        classes: 'example1'
    }, {
        title: 'Example 2',
        inline: 'span',
        classes: 'example2'
    }, {
        title: 'Table styles'
    }, {
        title: 'Table row 1',
        selector: 'tr',
        classes: 'tablerow1'
    }],
    directionality : 'rtl'
});

function example_image_upload_handler (blobInfo, success, failure, progress) {
    var xhr, formData;


    formData = new FormData();
    formData.append('file', blobInfo.blob(), blobInfo.filename());

    $.ajax({
        url : "/admin/upload/image",
        headers: {
            'X-CSRF-TOKEN': ""+$('input[name=_token]').val()+""
        },
        type: "POST",
        data : formData,
        processData: false,
        contentType: false,
        success:function(data){
            if(data.status=='error')
            {
                toastr.success(data.message, ''  , {
                    rtl: true,
                    positionClass: 'toast-top-right'
                });

            }else
            {
                success(data.url);

            }

        },
        error: function(){

        }
    });


};

//==============end tinymc
