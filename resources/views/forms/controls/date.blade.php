
<div class="form-group">
	<label class="control-label" for="{{ $id }}">{{ $label }}</label>

	<div class="input-group">
		<div class="input-group-addon">
			<i class="fa fa-calendar"></i>
		</div>
		<input type="text" class="form-control" name="{{ $id }}" id="{{ $id }}" placeholder="" value="{{ old($id, $defaultValue) }}">
	</div>
	<!-- /.input group -->
</div>

<script src="/libs/adminLTE/plugins/input-mask/jquery.inputmask.js"></script>
<script src="/libs/adminLTE/plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
<script src="/libs/adminLTE/plugins/input-mask/jquery.inputmask.extensions.js"></script>
<script>
	$(function () {
	  $("#{{ $id }}").inputmask("yyyy-mm-dd", {"placeholder": "yyyy-mm-dd"});}
	);
</script>
