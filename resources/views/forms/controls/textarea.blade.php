<div class="form-group">
	<label class="control-label" for="{{ $id }}">{{ $label }}</label>
 	<textarea name="{{ $id }}" id="{{ $id }}" rows="10" class="form-control" placeholder="">{!! old($id, $defaultValue) !!}</textarea>
</div>

@section('JS')
	<script type="text/javascript">
		$('#{{ $id }}').wysihtml5();
	</script>
@stop

