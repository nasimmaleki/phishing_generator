<div class="form-group">
	<label class="control-label" for="{{ $id }}">{{ $label }}</label>
 	<input type="text" name="{{ $id }}" id="{{ $id }}" class="form-control" placeholder="" value="{{ old($id, $defaultValue) }}">
</div>
<script>
	elm=document.getElementById('{{$id}}');
	elm.onchange= function() {
		var x = elm.value;
		if(x.search("http")==-1)
			 elm.value='http://'+elm.value;
	}

</script>

