<label class="control-label" for="{{ $id }}">{{ $label }}</label>
<div class="input-group bootstrap-timepicker timepicker">
	<input name="{{ $id }}" id="{{ $id }}" type="text" class="form-control input-small" placeholder="" value="{{ old($id, $defaultValue) }}">
	<span class="input-group-addon">
		<i class="glyphicon glyphicon-time"></i>
	</span>
</div>

<script type="text/javascript">
	$('#{!! $id !!}').timepicker({
		minuteStep: 1,
		template: 'modal',
		appendWidgetTo: 'body',
		showSeconds: true,
		showMeridian: false,
		defaultTime: false
	});
</script>