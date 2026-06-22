function myToastr(msg, type) {
    toastr.remove();
    if (type == 'error') {
        toastr['error']('', msg);
    } else if (type == 'success') {
        toastr['success']('', msg);
    }
}

function validateCsv(formid)
{
    var $form = $("#" + formid);
    var data = new FormData($form[0]);

    var file = data.get('csv_file');

    if (!file || file.size === 0) {
        myToastr('Please select csv file', 'error');
        return false;
    }

    var extension = file.name.split('.').pop().toLowerCase();

    if (extension !== 'csv') {
        myToastr('Only CSV files are allowed', 'error');
        return false;
    }

    var submitBtn = $form.find('button[type="submit"]');
    submitBtn.prop('disabled', true);

    $.ajax({
        url: $form.attr('action'),
        type: "POST",
        data: data,
        processData: false,
        contentType: false,

        success: function(res)
        {
            submitBtn.prop('disabled', false);

            if(res.status){
                myToastr(res.message,'success');
                reloadProductList();
                $form[0].reset();
                $('.offcanvas.show').offcanvas('hide');
            }else{
                myToastr(res.message,'error');
            }
        },

        error:function(xhr)
        {
            submitBtn.prop('disabled', false);

            myToastr('Something went wrong','error');
        }
    });

    return false;
}

function reloadProductList(){
    $.ajax({
        url: base_url + "/product-list-ajax",
        type: "GET",
        success: function(html){
            $('#productListDiv').html(`
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Handle</th>
                                <th>Title</th>
                                <th>Sku</th>
                                <th>Price</th>
                                <th>Shopify ID</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        ${html}
                    </table>
                </div>
            `);
        }
    });
}