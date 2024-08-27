@extends('layouts/layoutMaster')
@section('title', lang('SOTK Data'))


@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-style')
<style id = "myStyles">

</style>
@endsection

@section('page-script')
<script src="{{ asset('assets/js/orgchart.js') }}"></script>
<script>
//JavaScript
let options = getOptions();
let chart = new OrgChart(document.getElementById("tree"), {
    enableSearch: false,
    enableDragDrop: false,
    mouseScrool: OrgChart.none,
    scaleInitial: options.scaleInitial,
    tags: {
        "assistant": {
            template: "ula"
        }
    },
    nodeBinding: {
        field_0: "name",
        field_1: "title",
        img_0: "img"
    }
});

let sotk = @json($sotk);
chart.load(sotk);

function getOptions(){
    const searchParams = new URLSearchParams(window.location.search);
    let fit = searchParams.get('fit');
    let scaleInitial = 1;
    if (fit == 'yes'){
        scaleInitial = OrgChart.match.boundary;
    }
    return {scaleInitial};
}
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('SOTK Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Chart') }}</li>
  </ol>
</nav>

<div id="tree"></div>
@endsection
