<div class="form-group" id="{{ $id }}-gallery">
	<label class="control-label" >{{ $label }}</label>
	<script>
		$('#{{ $id }}-gallery').formGallery({
			items: {!!  $images or '[]' !!},
			name: '{{ $id }}'
		});
	</script>
</div>


