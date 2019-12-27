<div class="form-group">
	<label class="control-label" for="{{ $id }}">{{ $label }}</label>
	@if(isset($video))
		<br/><video width="320" height="240" controls>
				<source src="{{ $video }}">
				Your browser does not support the video tag.
			</video>
	@endif
 	<input type="file" name="{{ $id }}" id="{{ $id }}" class="form-control" placeholder="">
</div>


