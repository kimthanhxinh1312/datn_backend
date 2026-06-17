<script>
    $(document).ready(function(){

        $(".form-seo").submit(function(event){
            event.preventDefault();
            
            let _token = $("input[name='_token']").val();
            let data = new FormData();
            
            // Lấy tất cả input, select, textarea có class form-control
            const inputs = Array.from(this.querySelectorAll("input.form-control, select.form-control, textarea.form-control"));
            
            inputs.forEach(function(input){
                if(input.name && input.name !== '_token'){
                    if(input.tagName === 'SELECT' && input.multiple){
                        let selectedValues = Array.from(input.selectedOptions).map(option => option.value);
                        selectedValues.forEach(value => {
                            data.append(input.name + '[]', value);
                        });
                    } else {
                        data.append(input.name, input.value.trim());
                    }
                }
            });
            
            data.append("_token", _token);
            
            // Hiển thị loading (tùy chọn)
            $("button[type='submit']").prop('disabled', true).text('Đang xử lý...');
            
            $.ajax({
                url : '{{route('admin.product_catelogue.store')}}',
                type: "POST",
                dataType: "json",
                data : data,
                contentType: false,
                processData: false,
                success : function(res){
                    // Xóa tất cả message lỗi cũ
                    $(".text-danger, .message-error").text("");
                    // Reset form
                    $(".form-seo")[0].reset();
                    // Hiển thị thông báo thành công
                    toastMessage(res[1], res[0], '{{route('admin.product_catelogue')}}');
                },
                error : function(error){
                    // Kích hoạt lại button submit
                    $("button[type='submit']").prop('disabled', false).text('Thêm mới');
                    
                    // Xóa message cũ
                    $(".text-danger, .message-error").text("");
                    
                    // Xử lý lỗi validation từ server
                    if(error.status === 422 && error.responseJSON.errors){
                        let errors = error.responseJSON.errors;
                        console.log(errors);
                        
                        Object.keys(errors).forEach(function(field){
                            // Tìm input theo name
                            const input = document.querySelector(`input[name="${field}"]`);
                            const select = document.querySelector(`select[name="${field}"]`);
                            const textarea = document.querySelector(`textarea[name="${field}"]`);
                            
                            let errorMessage = errors[field][0]; // Lấy message lỗi đầu tiên
                            
                            if(input){
                                // Tìm hoặc tạo span hiển thị lỗi
                                let messageSpan = input.parentElement.querySelector(".text-danger");
                                if(!messageSpan){
                                    messageSpan = document.createElement("span");
                                    messageSpan.className = "text-danger";
                                    input.parentElement.appendChild(messageSpan);
                                }
                                messageSpan.innerText = errorMessage;
                                // Thêm class highlight cho input (tùy chọn)
                                input.classList.add("is-invalid");
                            }
                            
                            if(select){
                                let messageSpan = select.parentElement.querySelector(".message-error");
                                if(!messageSpan){
                                    messageSpan = document.createElement("p");
                                    messageSpan.className = "message-error text-danger";
                                    select.parentElement.appendChild(messageSpan);
                                }
                                messageSpan.innerText = errorMessage;
                                select.classList.add("is-invalid");
                            }
                            
                            if(textarea){
                                let messageSpan = textarea.parentElement.querySelector(".text-danger");
                                if(!messageSpan){
                                    messageSpan = document.createElement("span");
                                    messageSpan.className = "text-danger";
                                    textarea.parentElement.appendChild(messageSpan);
                                }
                                messageSpan.innerText = errorMessage;
                                textarea.classList.add("is-invalid");
                            }
                        });
                    } else {
                        // Xử lý lỗi server (500)
                        toastMessage('Có lỗi xảy ra, vui lòng thử lại sau', 'error');
                    }
                },
                complete: function(){
                    // Kích hoạt lại button submit (nếu chưa được kích hoạt ở error)
                    $("button[type='submit']").prop('disabled', false).text('Thêm mới');
                }
            });
        });
        
        // Xóa class is-invalid khi người dùng bắt đầu nhập
        $(document).on('input', '.form-control', function(){
            $(this).removeClass('is-invalid');
            $(this).parent().find(".text-danger, .message-error").text("");
        });
        
    });
</script>