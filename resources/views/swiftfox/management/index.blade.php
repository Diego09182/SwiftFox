@extends('layouts.app')

@section('content')

    @include('component.navigation')
    @include('component.serve.message')
    @include('component.logoutbanner')
    @include('component.toolbar')
    @include('component.managementlist')

    <div class="container">
        <div class="row">
            <div class="col m12">
                <ul class="tabs">
                    <li class="tab col m3"><a href="#clubForm"><h5>創建社團</h5></a></li>
                    <li class="tab col m3"><a href="#activityForm"><h5>創建活動</h5></a></li>
                    <li class="tab col m3"><a href="#bulletinForm"><h5>創建公告</h5></a></li>
                    <li class="tab col m3"><a href="#prizeForm"><h5>創建獎品</h5></a></li>
                </ul>
            </div>
        </div>
    </div>

    <div id="clubForm" class="col m12">
        @include('component.form.club')
    </div>

    <div id="activityForm" class="col m12">
        @include('component.form.activity')
    </div>

    <div id="bulletinForm" class="col m12">
        @include('component.form.bulletin')
    </div>

    <div id="prizeForm" class="col m12">
        @include('component.form.prize')
    </div>

    <br><br><br>

    @include('component.footer')

@endsection


@section('scripts')

<script type="text/javascript">

/**
 * =========================
 * CSRF 全域設定
 * =========================
 */
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});


/**
 * =========================
 * Datepicker 初始化
 * =========================
 */
$(document).ready(function () {
    $('.datepicker').datepicker({
        format: 'yyyy-mm-dd',
        autoClose: true
    });
});


/**
 * =========================
 * AJAX 共用函式
 * =========================
 */
function ajaxFormSubmit(form, url) {

    let formData = new FormData(form);

    $.ajax({
        url: url,
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function(response) {
            M.toast({ html: response.message });
        },

        error: function(xhr) {

            let message = '';

            if (xhr.responseJSON && xhr.responseJSON.errors) {
                let errors = xhr.responseJSON.errors;

                for (let key in errors) {
                    message += errors[key][0] + '<br>';
                }
            } else {
                message = '發生未知錯誤';
            }

            M.toast({ html: message });
        }
    });
}


/**
 * =========================
 * 社團
 * =========================
 */
$(document).on('submit', '#clubForm form', function(e) {
    e.preventDefault();
    ajaxFormSubmit(this, "{{ route('club.store') }}");
});


/**
 * =========================
 * 活動
 * =========================
 */
$(document).on('submit', '#activityForm form', function(e) {
    e.preventDefault();
    ajaxFormSubmit(this, "{{ route('activity.store') }}");
});


/**
 * =========================
 * 公告
 * =========================
 */
$(document).on('submit', '#bulletinForm form', function(e) {
    e.preventDefault();
    ajaxFormSubmit(this, "{{ route('bulletin.store') }}");
});

</script>

@endsection
