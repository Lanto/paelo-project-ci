<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        tinymce.init({
            selector: '#label_fr, #label_en',
            menubar: false,
            statusbar: false,
            height: 220,
            branding: false,
            promotion: false,
            plugins: 'lists',
            toolbar: 'undo redo | forecolor | bold italic | alignleft aligncenter alignright alignjustify | outdent indent',
            valid_elements: 'p[style],strong,em,span[style],br',
            valid_styles: {
                '*': 'color,text-align',
            },
            setup: function (editor) {
                editor.on('change', function () {
                    editor.save();
                });
            },
        });

        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function () {
                tinymce.triggerSave();
            });
        }
    });
</script>
