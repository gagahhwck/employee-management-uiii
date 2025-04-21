@extends('layouts/layoutMaster')
@section('title', lang('SOTK Data'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/orgChart/orgchart.scss') }}" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/orgChart/orgchart.js') }}" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ asset('assets/vendor/libs/orgChart/jquery.orgchart.js') }}" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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

  .orgchart .node .title {
      background-color: #00778B;
  }

  .orgchart .node .content {
        border-color: #003B5C;
    }

  .orgchart .ngx-org-ceo .title {
      background-color: #00778B;
  }

  .orgchart .ngx-org-ceo .content {
      border-color: #003B5C;
  }
</style>
@endsection

@section('page-script')
<script>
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
    $.ajax({
      url: apiUrl + '/15b553b456879fdb3c38ebafe4d33d76',
      type: 'GET',
      dataType: 'json',
      success: function(response){
        let datasource  = response.data[0];

        var nodeTemplate = function (data) {
          if (data.name) return `<div class="title"><label class="text">${data.name || ''}</label></div><div class="content">${data.title}</div>`;
          else return `<div class="content-notitle">${data.title}</div>`
        };

        $('#chart-container').orgchart({
          'pan': true,
          'zoom': true,
          'zoominLimit': isFireFox ? 7 : undefined,
          'zoomoutLimit': isFireFox ? 0.5 : undefined,
          'data': datasource,
          'depth': 999,
          'nodeContent': 'title',
          'nodeID': 'employeeidentitynumber',
          'nodeTemplate': nodeTemplate,
          'createNode': function ($node, data) {
              if (data.image) {
                  $node.find('.title').before(`<img src="${data.image}" style="width:40px;height:40px;border-radius:50%;margin: 5px auto;">`);
              }
              if (data.title) {
                  $node.find('.title').html(data.title);
              }
              if (data.leveloffset) {
                  $node.css({
                    'margin-top': (data.leveloffset * 195) + 'px',
                    '--top': (-11 - data.leveloffset * 195) + 'px',
                    '--height': (9 + data.leveloffset * 195) + 'px',
                    '--top-cross-point': (-13 - data.leveloffset * 195) + 'px',
                    '--height-cross-point': (11 + data.leveloffset * 195) + 'px'
                  });
              }
          }
        });
      },
      error: function(response){
        console.error('Failed to fetch org chart data', err);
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
      <a href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('SOTK Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Chart') }}</li>
  </ol>
</nav>

<div id="chart-container"></div>
@endsection
