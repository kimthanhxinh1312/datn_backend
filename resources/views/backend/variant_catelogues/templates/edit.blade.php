@extends("backend.index")
@section("style")
@include('backend.components.head')
<link rel="stylesheet" href="{{asset("backend/css/upload.css")}}">
<style>
    .form-user_create .row .col-md-6{
    flex: 0 0 auto !important;
    margin-bottom: 4px;

}
.form-user_create .row .col-md-6 > p{
    margin: 0;
}
</style>
@endsection
@section("title")
{{$title}} 
@endsection
@section("content")
@include("backend.components.breadcrumb")
<div class="wrapper wrapper-content animated fadeInRight">
    @include("backend.variant_catelogues.components.formedit")
</div>
@endsection
@push("scripts")
@include('backend.components.scripts');
{{-- @include("backend.variant_catelogues.handles.update"); --}}
<script>
$(document).on("submit", ".form-update", function(e){
    e.preventDefault();

    let form = $(this);
    let url = form.attr("action");
    let formData = form.serialize();

    let btn = form.find("button");
    btn.prop("disabled", true).text("Đang xử lý...");

    $.ajax({
        url: url,
        type: "POST",
        data: formData,

        success: function(res){
            if(res.success){
                Swal.fire({
                    icon: "success",
                    title: "Thành công",
                    text: res.message || "Cập nhật thành công",
                    confirmButtonText: "OK"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = res.redirect;
                    }
                });

            } else {
                Swal.fire("Lỗi", "Cập nhật thất bại", "error");
                btn.prop("disabled", false).text("Cập nhật");
            }
        },

        error: function(error){
            btn.prop("disabled", false).text("Cập nhật");

            $("p.text-danger").text("");

            if(error.responseJSON && error.responseJSON.errors){
                let errors = error.responseJSON.errors;

                Object.keys(errors).forEach(function(field){
                    let input = document.querySelector(`[name="${field}"]`);
                    if(input){
                        let message = input.parentElement.querySelector("p.text-danger");
                        if(message){
                            message.innerText = errors[field][0];
                        }
                    }
                });
            } else {
                Swal.fire("Lỗi", "Có lỗi xảy ra", "error");
            }
        }
    });
});
</script>
@endpush