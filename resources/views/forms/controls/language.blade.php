<div class="form-group">
	<label for="language" class="control-label">Language</label>
	<select name="language" id="language" class="form-control">
		@foreach($languages as $languageCode => $languageName)
			<option value="{{ $languageCode }}" {{ $languageCode == old('language') ? 'selected' : '' }}>{{ trans("general.$languageName") }}</option>
		@endforeach
	</select>
</div>