
<div class="container-fluid p-4" style="background-color:#dfdede">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Event Information</h4>
                    <a href="{{ route('events.create') }}" class="btn btn-success">Create Event</a>
                </div>
                <div class="card-body ">
                    <div class="table-responsive">
                        <table id="eventData" class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Serial</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Event Date</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Location</th>
                                    <th scope="col">Descriptioin</th>
                                    <th scope="col">Status</th>
                                    <th scope="col-2">Action</th>
                                </tr>
                            </thead>
                            <tbody id="eventList"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    let eventTable;

    async function getEventList() {
        try {
            let res = await axios.get("{{ route('events.list') }}");
            let eventList = $('#eventList');
            eventList.empty();

            res.data.forEach(function(item, index) {
                let row = `
                <tr>
                    <td>${index + 1}</td> 
                    <td><img src="{{ asset('storage/') }}/${item.image}" class="product-img-2" />                                       
                    <td>${item.event_date}</td>
                    <td>${item.title.substring(0,10)} ...</td>
                    <td>${item.category}</td>
                    <td>${item.location}</td>
                    <td>${item.description.substring(0, 40)}...</td>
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
                eventList.append(row);
            });

            // Edit button click handler
          $('.editBtn').on('click', function() {
                let id = $(this).data('id');
                window.location.href = `/events/${id}/edit`;
            });

            // Delete button click handler
            $('.deleteBtn').on('click', function() {
                let id = $(this).data('id');
                $("#delete-modal").modal('show');
                $("#deleteID").val(id);
            });



            if ($.fn.DataTable.isDataTable('#eventData')) {
                $('#eventData').DataTable().clear().destroy();
            }

            eventTable = $('#eventData').DataTable({
                order: [
                    [0, 'asc']
                ],
                pageLength: 5,
                lengthMenu: [5, 10, 15, 20, 30],
                language: {
                    emptyTable: "No event data available"
                }
            });

        } catch (error) {
            console.error("Error fetching event list:", error);
        }
    }

    getEventList();
</script>