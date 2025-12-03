{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laravel AJAX CRUD</title>

    <!-- Bootstrap CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- DataTable CDN -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>

<div class="container mt-4">
    <h2 class="text-center mb-4">Laravel AJAX CRUD</h2>

    <!-- Create Button -->
    <button class="btn btn-primary mb-3" id="createNew">Create Employee</button>

    <!-- Data Table -->
    <table class="table table-bordered" id="employeeTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal fade" id="ajaxModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="employeeForm">
                    @csrf
                    <input type="hidden" name="id" id="id">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Address</label>
                        <textarea id="address" name="address" class="form-control" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-success" id="saveBtn">Save</button>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
$(function () {

    loadTable();

    function loadTable() {
        $.get("/employees/data", function (data) {
            let rows = "";
            data.forEach(employee => {
                rows += `
                    <tr>
                        <td>${employee.id}</td>
                        <td>${employee.name}</td>
                        <td>${employee.email}</td>
                        <td>${employee.address}</td>
                        <td>
                            <button class="btn btn-info btn-sm editBtn" data-id="${employee.id}">Edit</button>
                            <button class="btn btn-danger btn-sm deleteBtn" data-id="${employee.id}">Delete</button>
                        </td>
                    </tr>
                `;
            });
            $("#employeeTable tbody").html(rows);
        });
    }

    $("#createNew").on("click", function () {
        $("#modalHeading").text("Create Employee");
        $("#employeeForm")[0].reset();
        $("#id").val("");
        $("#ajaxModal").modal("show");
    });

    $("#employeeTable").on("click", ".editBtn", function () {
        let id = $(this).data("id");

        $.get("/employees/" + id + "/edit", function (data) {
            $("#modalHeading").text("Edit Employee");
            $("#id").val(data.id);
            $("#name").val(data.name);
            $("#email").val(data.email);
            $("#address").val(data.address);
            $("#ajaxModal").modal("show");
        });
    });

    $("#employeeTable").on("click", ".deleteBtn", function () {
        let id = $(this).data("id");

        if (confirm("Are you sure?")) {
            $.ajax({
                url: "/employees/" + id,
                type: "DELETE",
                data: { _token: "{{ csrf_token() }}" },
                success: function () {
                    loadTable();
                }
            });
        }
    });

    $("#employeeForm").on("submit", function (e) {
        e.preventDefault();

        $.ajax({
            url: "/employees",
            method: "POST",
            data: $(this).serialize(),
            success: function () {
                $("#ajaxModal").modal("hide");
                loadTable();
            }
        });
    });

});
</script>

</body>
</html> --}}


<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
    <link rel="stylesheet" 
          href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
</head>
<body>

<h2 style="margin:20px;">Employees Table</h2>

<table class="table data-table" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
    </thead>
</table>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<script>
$(function () {
$('.data-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('employees.data') }}",
    columns: [
        {data: 'id', name: 'id'},
        {data: 'name', name: 'name'},
        {data: 'email', name: 'email'},
        {data: 'address', name: 'address'},
        {data: 'action', name: 'action', orderable: false, searchable: false},
    ]
});

    });

</script>
<script>
$(function () {

    loadTable();

    function loadTable() {
        $.get("/employees/data", function (data) {
            let rows = "";
            data.forEach(employee => {
                rows += `
                    <tr>
                        <td>${employee.id}</td>
                        <td>${employee.name}</td>
                        <td>${employee.email}</td>
                        <td>${employee.address}</td>
                        <td>
                            <button class="btn btn-info btn-sm editBtn" data-id="${employee.id}">Edit</button>
                            <button class="btn btn-danger btn-sm deleteBtn" data-id="${employee.id}">Delete</button>
                        </td>
                    </tr>
                `;
            });
            $("#employeeTable tbody").html(rows);
        });
    }

    $("#createNew").on("click", function () {
        $("#modalHeading").text("Create Employee");
        $("#employeeForm")[0].reset();
        $("#id").val("");
        $("#ajaxModal").modal("show");
    });

    $("#employeeTable").on("click", ".editBtn", function () {
        let id = $(this).data("id");

        $.get("/employees/" + id + "/edit", function (data) {
            $("#modalHeading").text("Edit Employee");
            $("#id").val(data.id);
            $("#name").val(data.name);
            $("#email").val(data.email);
            $("#address").val(data.address);
            $("#ajaxModal").modal("show");
        });
    });

    $("#employeeTable").on("click", ".deleteBtn", function () {
        let id = $(this).data("id");

        if (confirm("Are you sure?")) {
            $.ajax({
                url: "/employees/" + id,
                type: "DELETE",
                data: { _token: "{{ csrf_token() }}" },
                success: function () {
                    loadTable();
                }
            });
        }
    });

    $("#employeeForm").on("submit", function (e) {
        e.preventDefault();

        $.ajax({
            url: "/employees",
            method: "POST",
            data: $(this).serialize(),
            success: function () {
                $("#ajaxModal").modal("hide");
                loadTable();
            }
        });
    });

});
</script>

</body>
</html>
