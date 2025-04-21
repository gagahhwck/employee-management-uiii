@extends('layouts/layoutMaster')
@section('title', lang('SOTK Data'))


@section('vendor-style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/orgchart/5.0.0/css/jquery.orgchart.css" integrity="sha512-5n6uZMAXFfsFB/7EnP7/6HwUOLpWGtSuYZMg9lM7K+RRhDmQoKQOUABjRn+Pl8MdhaXBdwmxB/j0aivqOLryOw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

@endsection

@section('vendor-script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/orgchart/5.0.0/js/jquery.orgchart.js" integrity="sha512-6TR3veVI1LKFKaoyIiNDU+chMoYN5g2Sw7pqsM3IYJb8Ye0KKpfdPYne2J0SJlzW3C0mbADVqte35rl85rNn/w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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
  $(document).ready(function(){
    loading();
    $.ajax({
      url: apiUrl + '/15b553b456879fdb3c38ebafe4d33d76',
      type: 'GET',
      dataType: 'json',
      success: function(response){
        Swal.close();
        let root = response.data[0];
        console.log(root);

        $('#chart-container').orgchart({
          'data': root,
          'nodeContent': 'title',
          'pan': true,
          'zoom': true,
          'direction': 't2b',
          'depth': 999,
          'nodeID': 'employeeidentitynumber',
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
