<div class="container-fluid p-4" style="background-color:#dfdede">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Blog Information</h4>
                    <a href="{{ route('blogs.create') }}" class="btn btn-success">Create Post</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="blogData" class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Serial</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="blogList"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    let blogTable;

    async function getBlogList() {
        try {
            let res = await axios.get("{{ route('blogs.list') }}");
            let blogList = $('#blogList');
            blogList.empty();

            res.data.forEach(function(item, index) {
                let row = `
                <tr>
                    <td>${index + 1}</td>
                    <td><img src="{{ asset('storage/blog') }}/${item.image}" class="product-img-2" />
                    <td>${item.title.substring(0, 20)} ...</td>
                    <td>${item.description.substring(0, 60)}...</td>
                    <td> <span class="badge bg-gradient-quepal">${item.status ?? 'draft'}</span></td>
                    <td>
                        <button data-id="${item.id}" class="btn editBtn btn-sm btn-outline-success">
                            <i class="far fa-edit"></i>
                        </button>
                        <button data-id="${item.id}" class="btn deleteBtn btn-sm btn-outline-danger">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>`;
                blogList.append(row);
            });

            // Edit button click handler
         
            $('.editBtn').on('click', function() {
                let id = $(this).data('id');
                window.location.href = `/blogs/${id}/edit`;
            });


            // Delete button click handler
            $('.deleteBtn').on('click', function() {
                let id = $(this).data('id');
                $("#delete-modal").modal('show');
                $("#deleteID").val(id);
            });



            if ($.fn.DataTable.isDataTable('#blogData')) {
                $('#blogData').DataTable().clear().destroy();
            }

            blogTable = $('#blogData').DataTable({
                order: [
                    [0, 'asc']
                ],
                pageLength: 5,
                lengthMenu: [5, 10, 15, 20, 30],
                language: {
                    emptyTable: "No blog data available"
                }
            });

        } catch (error) {
            console.error("Error fetching blog list:", error);
        }
    }

    getBlogList();
</script>