@extends('layouts/layoutMaster')

@section('title', lang('Attendance Config'))
@section('vendor-script')

@endsection

@section('vendor-style')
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
  $('document').ready(function(){
        ajax_submit("form", (response) => {});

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
    <li class="breadcrumb-item active">
      <a href="{{ route('attendance.reset-device') }}">{{ lang('Attendance Config') }}</a>
    </li>
  </ol>
</nav>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Attendance Config') }}
      </h5>
    </div>
    <div></div>
  </div>
  <div class="card-body">
    <form action=" {{ api_url('/setting-present') }} " method="post" enctype="multipart/form-data">
      @csrf
      <div class="row mb-3">
        <label class="col-sm-2 col-form-label" for="basic-default-name">{{ lang('Check In') }}</label>
        <div class="col-sm-10">
          <input type="time" class="form-control" id="check_in" name="check_in" value="{{ date('H:i',strtotime($setting->check_in)) }}">
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-2 col-form-label" for="basic-default-name">{{ lang('Check Out') }}</label>
        <div class="col-sm-10">
          <input type="time" class="form-control" id="check_out" name="check_out" value="{{ date('H:i',strtotime($setting->check_out)) }}">
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-2 col-form-label" for="basic-default-name">{{ lang('Location') }}</label>
        <div class="col-sm-10">
          <input type="hidden" name="coordinates" id="coordinates" value="{{ $setting->coordinates }}">
          <div class="mt-2" id="map" name="map" style="width: 100%; height: 400px;"></div>
        </div>
      </div>
      {{-- <div class="form-group row">
          <div class="col-sm-3"><label for="check_in" class="form-control-label col-form-label">Check In</label></div>
          <div class="col-sm-9">
              <input type="time" class="form-control  @error('check_in') is-invalid @enderror" id="check_in" name="check_in" value="{{ date('H:i',strtotime($setting->check_in)) }}">
              @error('check_in') <span class="invalid-feedback" role="alert">{{ $message }}</span> @enderror
          </div>
      </div>
      <div class="form-group row">
          <div class="col-sm-3"><label for="check_out" class="form-control-label col-form-label">Check Out</label></div>
          <div class="col-sm-9">
              <input type="time" class="form-control @error('check_out') is-invalid @enderror" id="check_out" name="check_out" value="{{ date('H:i',strtotime($setting->check_out)) }}">
              @error('check_out') <span class="invalid-feedback" role="alert">{{ $message }}</span> @enderror
          </div>
      </div>
      <div class="form-group">
          <label for="coordinates" class="form-control-label">Location</label>
          <input type="hidden" name="coordinates" id="coordinates" value="{{ $setting->coordinates }}">
          <div class="mt-2" id="map" name="map" style="width: 100%; height: 400px;"></div>
      </div> --}}
      <div class="card-footer text-end">
        <a href="{{ route('attendance.my-leave') }}" class="btn btn-secondary">{{ lang('Back') }}</a>
        <button type="submit" class="btn btn-primary btn-block">{{ lang('Submit') }}</button>
      </div>
    </form>
  </div>
</div>
@endsection
