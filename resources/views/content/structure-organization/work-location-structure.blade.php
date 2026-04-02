@extends('layouts.layoutMaster')
@section('title', lang('SOTK Data'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/orgChart/orgchart.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/orgChart/orgchart.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/orgChart/jquery-orgchart.js') }}"></script>
@endsection

@section('page-style')
<style>
  #chart-container {
      width: 100%;
      margin: 0 auto;
      width: 100%;
      height: 600px;
      overflow: auto;
      border: 1px solid #ccc;
      position: relative;
      background-color: white;
  }

  #chart-container .orgchart {
      min-width: 1200px;
      margin: 0 auto;
  }
</style>
@endsection

@section('page-script')
<script>
  function showLoading() {
    $('#loadingOverlay').fadeIn(200);
  }

  function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
  }

  const worklocationId = @json($work_location_id);
  
  const agent = window.navigator.userAgent.toLowerCase();
  let isFireFox = agent.indexOf('firefox') > -1;
  let zoom = 1;
  let activeTab = '';

  function toggleZoom(event){
    const oc = this.orgchart;
    var $chart = oc.$chart;
    const maxWidh = $chart.outerWidth(true);
    const maxHeight = $chart.outerHeight(true);
    const digit = maxWidh.toString().length + 1
    switch (event) {
      case 'in': this.zoom = this.zoom + 0.2; break
      case 'out': this.zoom = this.zoom <= 0.01 ? 0.01 : this.zoom - 0.2; break
      default: this.zoom = 1; break
    }
    if (this.isFirefox) {
      if (event === 'out') {
        var e = new WheelEvent("wheel", { deltaY: 100 });
        document.getElementById('chart-container').dispatchEvent(e);
      }
      else if (event === 'in') {
        var e = new WheelEvent("wheel", { deltaY: -100 });
        document.getElementById('chart-container').dispatchEvent(e);
      }
      else if (event === 'fitToScreen') {
        var e = new WheelEvent("wheel", { deltaY: 100 });
        const iteration = digit + 1
        for (let index = 0; index < iteration; index++) {
          document.getElementById('chart-container').dispatchEvent(e);
        }
        var $container = $('#chart-container');
        $container.scrollLeft(($container[0].scrollWidth - $container.width()) / 2);
      } else {
        const tempTab = this.activeTab
        this.activeTab = ''
        setTimeout(() => {
          this.activeTab = tempTab
          this.selectTab(tempTab)
        }, 1);
      }
    } else {
      const divider = this.getDivider(digit)
      let fitToScreen = maxWidh / divider
      if (fitToScreen < 0.1) fitToScreen = fitToScreen + 0.05
      if (event === 'fitToScreen') {
        this.zoom = fitToScreen
        $('#chart-container').css('zoom', fitToScreen);
      } else {
        $('#chart-container').css('zoom', this.zoom);
      }
      if (this.zoom === 1) $('#chart-container').css('height', `100vh`);
      else $('#chart-container').css('height', `${maxHeight * (this.zoom + 2)}px`);
    }
  }

  $(document).ready(function(){
    showLoading();
    $.ajax({
      url: "{{ config('api.ema') }}" + '/247a9c57113f039acd903eb378360f39/' + worklocationId,
      type: 'GET',
      dataType: 'json',
      success: function(response){
        hideLoading();
        let sotkInfo = response.titles[0];
        let datasource  = response.data[0];
        console.log(sotkInfo);
        
        $('#info-sotk-active').html(`
          <p class="mb-0 text-white">{{ lang('Current Structure Organization Active is') }} ${sotkInfo.name} - ${sotkInfo.description}</p>
        `);
        
        $('#chart-container').orgchart({
          'pan': true,
          'zoom': true,
          'zoominLimit': isFireFox ? 7 : undefined,
          'zoomoutLimit': isFireFox ? 0.5 : undefined,
          'data': datasource,
          'depth': 999,
          'nodeContent': 'name',
          'nodeID': 'employeeidentitynumber',
          'createNode': function ($node, data) {
              if (data.image) {
                  $node.find('.title').before(`<img src="${data.image}" style="width:60px;height:60px;border-radius:50%;margin: 5px auto; object-fit: cover; object-position: top;" />`);
              } else {
                  $node.find('.title').before(`<img src="https://sso.uiii.ac.id/storage/noavatar.png" style="width:60px;height:60px;border-radius:50%;margin: 5px auto; object-fit: cover; object-position: top;" />`);
              }
              if (data.title) {
                  $node.find('.title').html(data.title);
              }
              if (data.leveloffset) {
                  $node.css({
                    'margin-top': (data.leveloffset * 265) + 'px',
                    '--top': (-11 - data.leveloffset * 265) + 'px',
                    '--height': (9 + data.leveloffset * 265) + 'px',
                    '--top-cross-point': (-13 - data.leveloffset * 265) + 'px',
                    '--height-cross-point': (11 + data.leveloffset * 260) + 'px'
                  });
              }
          }
        });
      },
      error: function(response){
        console.error(response.responseJSON.message);
      }
    })
  });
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
      <a href="{{ route('organizational-structure.personal-position-sotk') }}">{{ lang('Employee Position Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Chart') }}</li>
  </ol>
</nav>
<div class="bg-info rounded p-2 mb-3" id="info-sotk-active"></div>
<div id="chart-container"></div>

<!-- Loading overlay -->
<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
@endsection


