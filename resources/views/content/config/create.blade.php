@extends('layouts.layoutMaster')

@section('title', lang('Attendance Config').' '.lang('Create'))
@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<style>
  .input-group .select2-container {
    flex: 1 1 auto;
    width: 1% !important;
    min-width: 0;
  }
  .input-group .select2-container .select2-selection {
    border-top-right-radius: 0 !important;
    border-bottom-right-radius: 0 !important;
    border-right: 0 !important;
  }
</style>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/libs/leaflet-src.js"></script>
<link rel="stylesheet" href="{{ url('/assets/vendor/libs/leaflet') }}/libs/leaflet.css"/>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/Leaflet.draw.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/Leaflet.Draw.Event.js"></script>
<link rel="stylesheet" href="{{ url('/assets/vendor/libs/leaflet') }}/src/leaflet.draw.css"/>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/Toolbar.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/Tooltip.js"></script>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/GeometryUtil.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/LatLngUtil.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/LineUtil.Intersect.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/Polygon.Intersect.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/Polyline.Intersect.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/TouchEvents.js"></script>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/DrawToolbar.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.Feature.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.SimpleShape.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.Polyline.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.Marker.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.Circle.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.CircleMarker.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.Polygon.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/draw/handler/Draw.Rectangle.js"></script>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/EditToolbar.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/EditToolbar.Edit.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/EditToolbar.Delete.js"></script>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/Control.Draw.js"></script>

<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/Edit.Poly.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/Edit.SimpleShape.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/Edit.Rectangle.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/Edit.Marker.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/Edit.CircleMarker.js"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/edit/handler/Edit.Circle.js"></script>
<link rel="stylesheet" href="{{ url('/assets/vendor/libs/leaflet') }}/src/locate/L.Control.Locate.min.css" />
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/locate/L.Control.Locate.min.js" charset="utf-8"></script>
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/ext/leaflet.ajax.js" charset="utf-8"></script>

<link rel="stylesheet" href="{{ url('/assets/vendor/libs/leaflet') }}/src/search/leaflet-search.css" />
<script src="{{ url('/assets/vendor/libs/leaflet') }}/src/search/leaflet-search.js" charset="utf-8"></script>
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    $('#employee').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.gw') }}" + '/users?status=1',
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.username,
          text: item.name,
        }
      })
    }));

    $('#day').select2({
      data: [
      { id: null, text: 'Select a day' },
      { id: '1', text: 'Monday' },
      { id: '2', text: 'Tuesday' },
      { id: '3', text: 'Wednesday' },
      { id: '4', text: 'Thursday' },
      { id: '5', text: 'Friday' },
      { id: '6', text: 'Saturday' },
      { id: '7', text: 'Sunday' },
      ],
      placeholder: 'Select a day',
    }).val(null).trigger('change');

    let location = JSON.parse($("#coordinates").val() == '' ? null : $("#coordinates").val());
        let map = new L.Map('map', { center: [-6.388551, 106.861918], zoom: 16, maxZoom: 20, zoomControl: true }),
        baselayer = {
            'osm': L.tileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxNativeZoom: 18, maxZoom: 20, attribution: '&copy; <a href="http://openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }),
            "google-satelit": L.tileLayer('http://www.google.cn/maps/vt?lyrs=s@189&gl=cn&x={x}&y={y}&z={z}', {
                maxNativeZoom: 18, maxZoom: 20, attribution: 'google-satelit'
            }),
            "google-hybrid": L.tileLayer('http://mt0.google.com/vt/lyrs=y&hl=en&x={x}&y={y}&z={z}', {
                maxNativeZoom: 18, maxZoom: 20, attribution: 'google-hybrid'
            }).addTo(map)
        },
        overlayer = {}, layerGroup = [], coordinates = [], drawnItems = L.featureGroup().addTo(map);

        L.control.layers(baselayer, overlayer, { position: 'bottomleft' }).addTo(map);
        L.control.locate({
            position: "bottomright"
        }).addTo(map);

        self.drawControlEdit = new L.Control.Draw({
            edit: {
                featureGroup: drawnItems,
                edit: true
            },
            draw: false
        });

        var polygon = L.polygon(location, {color: 'yellow'});
        map.fitBounds(polygon.getBounds());
        drawnItems.addLayer(polygon);
        map.addControl(drawControlEdit);

        map.on('draw:created', function(e) {
            var type = e.layerType,
                layer = e.layer;
            self.drawControlFull.remove();
            self.drawControlEdit.addTo(map);
            drawnItems.addLayer(layer);
            coordinates = layer.getLatLngs()[0];
            $("#coordinates").val(JSON.stringify(coordinates).replaceAll('{"lat":','[').replaceAll('"lng":','').replaceAll('}',']'));
        });

        map.on('draw:edited', function(e) {
            var layers = e.layers;
            layers.eachLayer(function(layer) {
                coordinates = layer.getLatLngs()[0];
                $("#coordinates").val(JSON.stringify(coordinates).replaceAll('{"lat":','[').replaceAll('"lng":','').replaceAll('}',']'));
            });
        });

        map.on('draw:deleted', function (e) {
            map.removeControl(drawControlFull);
            map.removeControl(drawControlEdit);
            drawnItems.clearLayers()
            let drawControl = {
                draw: {
                    polyline: false,
                    polygon: true,
                    rectangle: false,
                    circle: false,
                    marker: false,
                    circlemarker: false,
                },
            }
            self.drawControlFull = new L.Control.Draw(drawControl);
            map.addControl(drawControlFull);
            $("#coordinates").val('');
        });

        $('#select-all-employees').on('click', function() {
          showLoading();
          $.ajax({
            url: "{{ config('api.gw') }}" + '/users?status=1&employee=true&get_all=true',
            method: 'get',
            success: function(response) {
              hideLoading();
              $('#employee').empty();
              response.data.forEach(function(user) {
                $('#employee').append(new Option(user.name, user.username, true, true));
              });
              console.log(response.data);
              $('#employee').trigger('change');
            }
          });
        });

        ajax_submit('#form-config', (response) => window.location.href = baseUrl + '/pengaturan');
    });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0)">{{ lang('Employee Attendance') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('attendance.configuration') }}">{{ lang('Attendance Config') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('attendance.configuration.create') }}">{{ lang('Create') }}</a>
    </li>
  </ol>
</nav>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Attendance Config').' '.lang('Create') }}
      </h5>
    </div>
  </div>
  <form id="form-config" action="{{ api_url('sipres', 'setting-present') }}" method="post">
  <div class="card-body table-responsive">
      @csrf
      <div class="row">
        <div class="mb-2 col-sm-12">
            <label for="employee">{{ lang('Employee') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="user_id[]" id="employee" multiple></select>
            <button class="btn btn-success" type="button" id="select-all-employees">{{ lang('All Employees') }}</button>
        </div>
        <div class="mb-2 col-sm-6">
          <label for="day">{{ lang('Day') }} <span class="text-danger">*</span></label>
          <select class="form-select" name="day[]" id="day" multiple></select>
        </div>
        <div class="mb-2 col-sm-6">
          <label for="food-money">{{ lang('Daily Allowance') }} <span class="text-danger">*</span></label>
          <input type="text" name="food_money" id="food-money" class="form-control" placeholder="{{ lang('Example').' : 50000' }}" value="50000">
        </div>
        <div class="mb-2 col-sm-6">
            <label for="check-in">{{ lang('Check In Range') }} <span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="time" class="form-control" name="start_check_in" value="03:00">
                <span class="input-group-text">To</span>
                <input type="time" class="form-control" name="end_check_in" value="08:15">
            </div>
            <span class="invalid-feedback"></span>
        </div>
        <div class="mb-2 col-sm-6">
            <label for="check-out">{{ lang('Check Out Range') }} <span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="time" class="form-control" name="start_check_out" value="16:30">
                <span class="input-group-text">To</span>
                <input type="time" class="form-control" name="end_check_out" value="23:59">
            </div>
            <span class="invalid-feedback"></span>
        </div>
        <div class="mb-2 col-sm-6">
          <label for="break-time-start">{{ lang('Start Break') }} <span class="text-danger">*</span></label>
          <input type="time" name="break_time_start" id="break-time-start" class="form-control" value="12:00">
        </div>
        <div class="mb-2 col-sm-6">
          <label for="break-time-end">{{ lang('end Break') }} <span class="text-danger">*</span></label>
          <input type="time" name="break_time_end" id="break-time-end" class="form-control" value="13:00">
        </div>
        <div class="mb-2 col-sm-12">
          <label for="is_wfa">{{ lang('Type System Work') }} <span class="text-danger">*</span></label>
          <select class="form-select" name="is_wfa">
            <option value="0">{{ lang('Work Form Office') }}</option>
            <option value="1">{{ lang('Work From Anywere') }}</option>
          </select>
        </div>
        <div class="mb-2 col-sm-12">
          <label for="check-in">{{ lang('Location') }} <span class="text-danger">*</span></label>
          <input type="hidden" name="coordinates" id="coordinates" value="[[-6.388553156230055,106.86472177505493],[-6.387582894036241,106.86533331871034],[-6.386319417982755,106.865274310112],[-6.386234119908951,106.86714917421342],[-6.385962232203885,106.86713576316833],[-6.385951569937987,106.86527967453004],[-6.386004881265201,106.8633484840393],[-6.385311833578427,106.86330556869507],[-6.384586798071258,106.86309115961195],[-6.386271437817992,106.8613530881703],[-6.387998720915968,106.86085956171156],[-6.3893101727080674,106.86082724947482],[-6.3918371069261735,106.86083793640138],[-6.391783796206598,106.86203956604005],[-6.389821957861472,106.86199665069581],[-6.389800633490307,106.86232924461366],[-6.389139577543174,106.86232924461366],[-6.389150239742637,106.86311261728407],[-6.3903230803281295,106.86312317848207],[-6.390195134213102,106.86405658721925],[-6.38932083490398,106.86404602602126]]">
          <div class="mt-2" id="map" name="map" style="width: 100%; height: 400px;"></div>
        </div>
      </div>
    </div>
    <div class="card-footer text-end">
      <button type="submit" class="btn btn-primary">{{ lang('Save') }}</button>
      <a class="btn btn-secondary" href="{{ route('attendance.configuration') }}">{{ lang('Back') }}</a>
    </div>
  </form>
</div>

<!-- Loading overlay -->
<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
@endsection
