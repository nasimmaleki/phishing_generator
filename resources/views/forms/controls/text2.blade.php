<div class="form-group {{$class}}" >
	<label class="control-label" for="{{ $id }}">{{ $label }}</label>
 	<input type="text" name="{{ $id }}" id="{{ $id }}" class="form-control" placeholder="" value="{{ old($id, $defaultValue) }}">
</div>