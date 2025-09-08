@extends('backend.layout.app')

@section('title', 'Message List')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4"> Contact Messages</h2>

   <div class="table-responsive">
     <table class="table align-middle mb-0" id="messageData">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>তারিখ</th>
                <th>নাম</th>
                <th>বার্তা</th>
                <th>ব্যাচ</th>
                <th>ইমেইল</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="messageList">

        </tbody>
    </table>
   </div>
</div>
@endsection


<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.11.0/axios.min.js"></script>

<script>
    async function getMessage() {
        let res = await axios.get("/contact/messages/list");

        let messageList = $('#messageList');
        messageList.empty();

        res.data.forEach(function (item, index) {
            let row = `
                <tr>
                    <td>${index + 1}</td>
                    <td>${new Date(item['created_at']).toLocaleDateString()}</td>
                    <td>${item['name']}</td>
                    <td>${item['message']}</td>
                    <td>${item['batch']}</td>
                    <td>${item['email']}</td>
                    <td>
                    <button class="btn btn-outline-success"> Edit</button>
                    </td>                    
                </tr>`;
            messageList.append(row);
        });

        // Destroy previous DataTable if exists
        if ($.fn.DataTable.isDataTable('#messageData')) {
            $('#messageData').DataTable().destroy();
        }

        // Reinitialize
        $('#messageData').DataTable({
            order: [[0, 'asc']],
            lengthMenu: [5, 10, 15]
        });
    }

    // Call function on page load
    getMessage();
</script>



