<div class="form-group">
    <label class="control-label" for="{{ $id }}">{{ $label }}</label>
    <div id="{{ $id }}">
    </div>
    <script>
        $('#{{ $id  }}').autocomnlete({
            inputName: "{{ $id }}",

            ajax: '{{ $type }}',

            items: {!! json_encode(old($id,$items)) !!}
        });
    </script>
</div>
