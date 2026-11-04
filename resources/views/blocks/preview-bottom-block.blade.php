<!--- bottom-block preview --->
<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Wezwanie do działania - Stopka</div>
			<span class="acf-preview__slug">acf/bottom-block</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($bottom['title']))
		<p class="text-h5">{{ $bottom['title'] }}</p>
		@endif
		<p>Wezwanie do działania w stopce – treść edytowana w panelu administratora („Wezwanie do działania”).</p>
	</div>
</div>
