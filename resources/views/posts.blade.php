<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <title>Post Page</title>
</head>

<body>
    <div class="container">
        <div class="card mt-5">

            <div class="card-header p-3">
                <h3>Example IT-Solution Stuff.com</h3>
            </div>

            <div class="card-body">

                <button class="btn btn-success mb-3" data-toggle="modal" data-target="#createModal">
                    Create Post
                </button>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Body</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="postList">
                        <!-- fetchPosts() fills this on page load -->
                    </tbody>
                </table>

            </div>
        </div>
    </div>


    <!-- CREATE MODAL -->
    <div class="modal fade" id="createModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Post</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="mt-2">
                        <label>Title:</label>
                        <input type="text" id="title" class="form-control">
                    </div>
                    <div class="mt-2">
                        <label>Body:</label>
                        <textarea id="body" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary create-post">Submit</button>
                </div>
            </div>
        </div>
    </div>


    <!-- EDIT MODAL -->
    <div class="modal fade" id="editModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Post</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-id">
                    <div class="mt-2">
                        <label>Title:</label>
                        <input type="text" id="edit-title" class="form-control">
                    </div>
                    <div class="mt-2">
                        <label>Body:</label>
                        <textarea id="edit-body" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary update-post">Update</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Full jQuery (NOT slim - slim breaks AJAX) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>


    <script>
        $(document).ready(function(){

            // Send CSRF token with every AJAX request
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });


            // ── FETCH ALL POSTS (runs on page load) ──────────────────────
            function fetchPosts(){
                $.ajax({
                    type: "GET",
                    url: "/posts/all",
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);
                        let row = '';
                        $.each(response.posts, function(key, post){
                            row += `
                                <tr id="row-${post.id}">
                                    <td>${post.id}</td>
                                    <td>${post.title}</td>
                                    <td>${post.body}</td>
                                    <td>
                                        <button class="btn btn-primary btn-sm edit-post"
                                            data-id="${post.id}"
                                            data-title="${post.title}"
                                            data-body="${post.body}">Edit</button>
                                        <button class="btn btn-danger btn-sm delete-post"
                                            data-id="${post.id}">Delete</button>
                                    </td>
                                </tr>
                            `;
                        });
                        $("#postList").html(row);
                    },
                    error: function(error) {
                        console.log(error);
                    }
                });
            }

            fetchPosts();


            // ── CREATE POST ───────────────────────────────────────────────
            $(".create-post").click(function(){
                let formData = {
                    title: $("#title").val(),
                    body:  $("#body").val()
                };

                $.ajax({
                    type: "POST",
                    url: "/posts",
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);
                        fetchPosts(); // Reload table to show new post
                        $("#title").val('');
                        $("#body").val('');
                        $("#createModal").modal('hide');
                    },
                    error: function(error) {
                        console.log(error);
                    }
                });
            });


            // ── OPEN EDIT MODAL ───────────────────────────────────────────
            $(document).on('click', '.edit-post', function(){
                $("#edit-id").val($(this).data('id'));
                $("#edit-title").val($(this).data('title'));
                $("#edit-body").val($(this).data('body'));
                $("#editModal").modal('show');
            });


            // ── UPDATE POST ───────────────────────────────────────────────
            $(".update-post").click(function(){
                let id = $("#edit-id").val();

                let formData = {
                    title:   $("#edit-title").val(),
                    body:    $("#edit-body").val(),
                    _method: 'PUT'
                };

                $.ajax({
                    type: "POST",
                    url: "/posts/" + id,
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);
                        fetchPosts(); // Reload table to show updated post
                        $("#editModal").modal('hide');
                    },
                    error: function(error) {
                        console.log(error);
                    }
                });
            });


            // ── DELETE POST ───────────────────────────────────────────────
            $(document).on('click', '.delete-post', function(){
                let id = $(this).data('id');

                if(!confirm("Are you sure you want to delete this post?")) return;

                $.ajax({
                    type: "DELETE",
                    url: "/posts/" + id,
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);
                        fetchPosts(); // Reload table after delete
                    },
                    error: function(error) {
                        console.log(error);
                    }
                });
            });


        });
    </script>

</body>
</html>
