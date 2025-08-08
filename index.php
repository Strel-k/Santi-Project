
<?php
require "db/db.php";
$mydb = new myDB();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script type="text/javascript" src="jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Student Management System</title>
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .search-info {
            margin: 10px 0;
            font-style: italic;
            color: #666;
        }
        .no-results {
            text-align: center;
            padding: 20px;
            color: #999;
            font-style: italic;
        }
        mark {
            background-color: yellow;
            padding: 1px 2px;
        }
        input [type="submit"] {
            justify-content: center;
            display: flex;
        }
    </style>
</head>
<body>
    <div class="container py-4">

        <div class="row justify-content-center">
            <div class="col-md-6">
                <form id="studentForm" method="post" action="db/request.php" class="p-4 bg-light rounded shadow-sm">
                    <input type="hidden" id="student_id" name="id" value="">
                    <div class="mb-3">
                        <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Full Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" id="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" id="course_year_section" name="course_year_section" class="form-control" placeholder="Course Year & Section" required>
                    </div>
                    <div class="d-flex gap-2">
                        <input type="submit" id="submitBtn" name="add_student" value="Add Student" class="btn btn-success">
                        <button type="button" id="cancelBtn" class="btn btn-secondary" style="display:none;" onclick="cancelEdit()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row justify-content-center my-4">
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" id="searchBox" class="form-control" placeholder="Search students..." autocomplete="off">
                </div>
                <div id="searchInfo" class="search-info text-center" style="display:none;"></div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course Year & Section</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="tBodyStudent">
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script type="text/javascript">
    var searchTimeout;
    var currentSearchTerm = '';
    
    $(document).ready(function() {
        loadStudents();
        
        $("#searchBox").on("input", function() {
            clearTimeout(searchTimeout);
            var searchTerm = $(this).val().trim();
            
            searchTimeout = setTimeout(function() {
                if (searchTerm !== currentSearchTerm) {
                    currentSearchTerm = searchTerm;
                    if (searchTerm.length > 0) {
                        searchStudents(searchTerm);
                    } else {
                        loadStudents();
                        hideSearchInfo();
                    }
                }
            }, 300);
        });
        
        $("#searchBox").on("keypress", function(e) {
            if (e.which === 13) {
                var searchTerm = $(this).val().trim();
                if (searchTerm.length > 0) {
                    searchStudents(searchTerm);
                } else {
                    loadStudents();
                    hideSearchInfo();
                }
            }
        });
    });
    
    function loadStudents(keepSearchInfo = false) {
        $.ajax({
            url: "db/request.php",
            method: "POST",
            data:{
                "get_student": true, 
            },
            success:function(result){
                var tBody = '';
                var cnt = 1;
                var datas = JSON.parse(result);
                
                if (datas.length === 0) {
                    tBody = '<tr><td colspan="5" class="no-results">No students found in the database</td></tr>';
                } else {
                    datas.forEach(function(data) { 
                        tBody += `<tr>`;
                        tBody += `<td>${cnt}</td>`;
                        tBody += `<td>${data['full_name']}</td>`;
                        tBody += `<td>${data['email']}</td>`;
                        tBody += `<td>${data['course_year_section']}</td>`;
                        tBody += `<td>
                            <button onclick="editStudent(${data['id']})" class="btn btn-primary btn-sm me-1">Edit</button>
                            <button onclick="deleteStudent(${data['id']})" class="btn btn-danger btn-sm">Delete</button>
                        </td>`;
                        tBody += `</tr>`;
                        cnt++;
                    });
                }
                
                $("#tBodyStudent").html(tBody);
                
                if (!keepSearchInfo) {
                    hideSearchInfo();
                }
            },
            error:function(error) {
                alert("Something wrong.");
            }
        });
    }
    
    function searchStudents(searchTerm) {
        $.ajax({
            url: "db/request.php",
            method: "POST",
            data: {
                "search_student": true,
                "search_term": searchTerm
            },
            success: function(result) {
                try {
                    var datas = JSON.parse(result);
                    displaySearchResults(datas, searchTerm);
                } catch(e) {
                    console.log("Search error:", e);
                    alert("Error processing search results");
                }
            },
            error: function(error) {
                console.log("Search AJAX error:", error);
                alert("Search failed. Please try again.");
            }
        });
    }
    
    function displaySearchResults(datas, searchTerm) {
        var tBody = '';
        var cnt = 1;
        
        if (datas.length === 0) {
            tBody = '<tr><td colspan="5" class="no-results">No students found matching "' + searchTerm + '"</td></tr>';
            showSearchInfo('No results found for "' + searchTerm + '"');
        } else {
            datas.forEach(function(data) {
                tBody += `<tr>`;
                tBody += `<td>${cnt}</td>`;
                tBody += `<td>${highlightSearchTerm(data['full_name'], searchTerm)}</td>`;
                tBody += `<td>${highlightSearchTerm(data['email'], searchTerm)}</td>`;
                tBody += `<td>${highlightSearchTerm(data['course_year_section'], searchTerm)}</td>`;
                tBody += `<td>
                    <button onclick="editStudent(${data['id']})" class="btn btn-primary btn-sm me-1">Edit</button>
                    <button onclick="deleteStudent(${data['id']})" class="btn btn-danger btn-sm">Delete</button>
                </td>`;
                tBody += `</tr>`;
                cnt++;
            });
            showSearchInfo('Found ' + datas.length + ' student(s) matching "' + searchTerm + '"');
        }
        
        $("#tBodyStudent").html(tBody);
    }
    
    function highlightSearchTerm(text, searchTerm) {
        if (!searchTerm || searchTerm.length === 0) {
            return text;
        }
        
        var regex = new RegExp('(' + searchTerm.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'gi');
        return text.replace(regex, '<mark>$1</mark>');
    }
    
    function showSearchInfo(message) {
        $("#searchInfo").text(message).show();
    }
    
    function hideSearchInfo() {
        $("#searchInfo").hide();
    }
    

    function deleteStudent(id) {
        if(confirm("Are you sure you want to delete this student?")) {
            $.ajax({
                url: "db/request.php",
                method: "POST",
                data:{
                    "delete_student": true, 
                    "id": id
                },
                success:function(result){
                    console.log("Delete response:", result);
                    var currentSearch = $("#searchBox").val().trim();
                    if (currentSearch.length > 0) {
                        searchStudents(currentSearch);
                    } else {
                        loadStudents();
                    }
                },
                error:function(error) {
                    console.log("Delete error:", error);
                    alert("Something wrong.");
                }
            });
        }
    }
    
    function editStudent(id) {
        $.ajax({
            url: "db/request.php",
            method: "POST",
            data: {
                "get_single_student": true,
                "id": id
            },
            success: function(result) {
                var student = JSON.parse(result);
                if (student) {
                    $("#student_id").val(student.id);
                    $("#full_name").val(student.full_name);
                    $("#email").val(student.email);
                    $("#course_year_section").val(student.course_year_section);
                    
                    $("#submitBtn").attr("name", "update_student").val("Update Student");
                    $("#cancelBtn").show();
                }
            },
            error: function(error) {
                console.log("Edit error:", error);
                alert("Something wrong.");
            }
        });
    }
    
    function cancelEdit() {
        $("#studentForm")[0].reset();
        $("#student_id").val("");
        $("#submitBtn").attr("name", "add_student").val("Add Student");
        $("#cancelBtn").hide();
    }
    // This is where the adding begins haha.
    $("#studentForm").on("submit", function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var action = $("#submitBtn").attr("name");
        formData += "&" + action + "=true";
        
        $.ajax({
            type: "POST",
            url: "db/request.php",
            data: formData,
            success: function(data) {
                console.log("Raw response:", data);
                try {
                    var response = JSON.parse(data);
                    console.log("Parsed response:", response);
                    if(response.status === 'success') {
                        alert(response.message);
                        var currentSearch = $("#searchBox").val().trim();
                        if (currentSearch.length > 0) {
                            searchStudents(currentSearch);
                        } else {
                            loadStudents();
                        }
                        $("#studentForm")[0].reset();
                        $("#student_id").val("");
                        $("#submitBtn").attr("name", "add_student").val("Add Student");
                        $("#cancelBtn").hide();
                    } else {
                        alert("Error: " + response.message);
                    }
                } catch(e) {
                    console.log("Response is not JSON:", data);
                    var currentSearch = $("#searchBox").val().trim();
                    if (currentSearch.length > 0) {
                        searchStudents(currentSearch);
                    } else {
                        loadStudents();
                    }
                    $("#studentForm")[0].reset();
                    $("#student_id").val("");
                    $("#submitBtn").attr("name", "add_student").val("Add Student");
                    $("#cancelBtn").hide();
                }
            },
            error: function(xhr, status, error) {   
                console.log("AJAX Error:", error);
                console.log("Status:", status);
                console.log("Response:", xhr.responseText);
                alert("Something went wrong: " + error);
            }
        });
    });
    </script>
</body>
</html>