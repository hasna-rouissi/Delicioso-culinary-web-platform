<!Doctype html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&family=Poppins:wght@300;400;500;600;700;800;900&family=Raleway:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('cssfile/bootstrap.css')}}">
    <link rel="icon" href="{{ asset('img/icon.png')}}">
    <link rel="stylesheet" href="{{ asset('cssfile/carousel.css')}}">
    <link rel="stylesheet" href="{{ asset('cssfile/styles.css')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('cssfile/app.css')}}">
    <link rel="stylesheet" href="{{ asset('cssfile/details.css')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="cssfile/admin-panel.css">
    <style>

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 9px;
            background-color: #f2f2f2;
        }

        .button-container {
            order: 1;
            padding-right: 0%/* This property sets the order of the button to make it appear on the right */
        }

        button {
            padding: 10px;
        }

        h1 {
            margin: 0;
            order: 0; /* This property sets the order of the h1 to make it appear on the left */
        }
    </style>
</head>

<body>

    <header>
    <div class="d-flex justify-content-between align-items-center">
        <h1><a href="{{ route('home1') }}" style=" color: rgb(238, 135, 31);"><i class="fa-solid fa-user" style=" color: rgb(238, 135, 31);"></i>Users </a></h1>
    </div>
        <!-- Button trigger modal -->
        <!--
        <div class="button-container">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#adduser" style="background-color:rgb(238, 135, 31); font-size: 20px; border-color:rgb(238, 135, 31);">
            Add User
        </button>
        </div>-->
        <form method="POST" action="{{ route('search.user') }}" class="mb-3">
            @csrf
            <div class="input-group">
                <input type="text" class="form-control" name="query" placeholder="Search users...">
                <button type="submit" class="btn btn-outline-secondary" style="color:rgb(238, 135, 31); ">Search</button>
                <button type="button" class="btn btn-outline-secondary" style="color:rgb(238, 135, 31); " onclick="resetSearch()">
                    <i class="fas fa-arrow-left"></i>
                </button>
            </div>
        </form>
    </header>

<div class="card-body table-responsive p-0" style="margin-top:150px";>
    <table class="table table-hover text-centers" style="margin-top: 0px">
        <tr  style="background-color: rgb(233, 138, 14);">
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Actions</th>
        </tr>
            @foreach ($user as $users)
        <tr>
            <td>{{$users['id']}}</td>
            <td>{{$users['name']}}</td>
            <td>{{$users['email']}}</td>
            <td>{{$users['password']}}</td>
            <td><!-- Modify Recipe Icon -->
                <a href="#" data-bs-toggle="modal" data-bs-target="#edituser{{ $users['id'] }}">
                    <i class="bi bi-pencil-fill" style="color: orange;font-size: 1em;"></i>
                </a>
            <!-- Delete Recipe Icon -->
            <a href="{{ route('delete.user', ['id' => $users['id']]) }}" onclick="return confirm('Are you sure you want to delete this user?')">
                <i class="bi bi-trash" style="color: orange;font-size: 1em;"></i>
            </a>
        </td>
    </tr>
            @endforeach
    </tbody>
    </table>
   </div>
   <script>
    // JavaScript function to reset the search
    function resetSearch() {
        // Redirect to the same page without the search query
        window.location.href = "{{ route('admin_user') }}";
    }
</script>
<br>
<br>
<br>
   <!-- Modal add user -->
<div class="modal fade" id="adduser" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('add.user') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header ">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa-solid fa-utensils" style="color:rgb(238, 135, 31);"></i> Add New User</h5>
                </div>
                <div class="modal-body">
                    <div class="input-group mb-3">
                        <span class="input-group-text bg-light text-dark">Name</span>
                        <input type="text" class="form-control" name="name" value="">
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text bg-light text-dark">Email</span>
                        <input type="text" class="form-control" name="email" value="">
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text bg-light text-dark">Password</span>
                        <input type="password" class="form-control" name="password" value="">
                    </div>


                </div>

                <div class="modal-footer">
                    <button type="reset" class="btn btn-outline-secondary" style="color: rgb(238, 135, 31); border-color: rgb(238, 135, 31);" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" style="background-color: rgb(238, 135, 31); border: rgb(238, 135, 31);" name="adduser">Add</button>
                </div>
            </div>
        </form>
    </div>
</div>
@foreach ($user as $users)

<!-- Edit User Modal -->
<div class="modal fade" id="edituser{{ $users['id'] }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('update.user', ['id' => $users['id']]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="bi bi-pencil-fill"></i> Edit User</h5>
                </div>
                <div class="modal-body">
                    <!-- Populate the form fields with existing recipe data -->
                    <div class="input-group mb-3">
                        <span class="input-group-text bg-light text-dark">Name</span>
                        <input type="text" class="form-control" name="name" value="{{ $users['name'] }}">
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text bg-light text-dark">Email</span>
                        <input type="text" class="form-control" name="email" value="{{ $users['email'] }}">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-outline-secondary" style="color: rgb(238, 135, 31); border-color: rgb(238, 135, 31);" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" style="background-color: rgb(238, 135, 31); border: rgb(238, 135, 31);" name="edituser">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach





</body>
