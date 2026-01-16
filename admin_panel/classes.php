<?php include('partials/_header.php') ?>

<!-- Sidebar -->
<?php include('partials/_sidebar.php') ?>
<!-- End of Sidebar -->

<!-- Main Content -->
<div class="content">
    <!-- Navbar -->
    <?php include("partials/_navbar.php"); ?>
    <!-- End of Navbar -->

    <main>
        <div class="header">
            <div class="left">
                <h1>Classes</h1>
                <ul class="breadcrumb">
                    <li><a href="#">Classes Management</a></li>
                </ul>
            </div>
        </div>

        <!-- Bottom Data -->
        <div class="bottom-data">
            <div class="orders">
                <!-- Nav tabs -->
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item me-1" role="presentation">
                        <button class="nav-link active" id="addClassTab" data-bs-toggle="tab" data-bs-target="#home" onclick="AddClassBtnClick()" type="button" role="tab" aria-controls="home" aria-selected="true">Add Class</button>
                    </li>
                    <li class="nav-item me-1" role="presentation">
                        <button class="nav-link" id="view-classes-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false" onclick="showClasses()">Show Classes</button>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane active" id="home" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                        <!-- Add Class Modal -->
                        <div class="classesTable">
                            <div class="header">
                                <i class='bx bx-receipt'></i>
                                <h3>Classes</h3>
                                <div class="class-btns">
                                    <div class="dropdown dropdown-center">
                                        <a class="notif" data-bs-toggle="dropdown" aria-expanded="false" id="dropDownListForSubmit">
                                            <i class='bx bx-filter'></i>
                                        </a>

                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#addClassModal">Add Class</a></li>
                                            <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#removeClassModal">Remove Class</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <br>
                            <div class="container add-remove">
                                <ul class="insights">
                                    <a class="addlink" data-bs-toggle="modal" data-bs-target="#addClassModal">
                                        <li class="additem">
                                            <i class='bx bxs-user-plus'></i>
                                            <span class="info">
                                                <h3>Add Class</h3>
                                            </span>
                                        </li>
                                    </a>

                                    <a class="removelink" data-bs-toggle="modal" data-bs-target="#removeClassModal">
                                        <li class="removeitem">
                                            <i class='bx bxs-user-minus'></i>
                                            <span class="info">
                                                <h3>Remove Class</h3>
                                            </span>
                                        </li>
                                    </a>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="profile" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                        <div class="showClasses">
                            <br>
                            <div class="header">
                                <i class='bx bx-list-ul'></i>
                                <h3>Classes List</h3>
                            </div>
                            <hr>
                            <br>

                            <!-- Class Filters -->
                            <div class="container" style="display: flex;">
                                <div class="row g-3 align-items-center">
                                    <div class="col-auto">
                                        <label for="inputPassword6" class="col-form-label">Class</label>
                                    </div>
                                    <div class="col-auto">
                                        <select class="form-select" id="search-class">
                                            <?php include('partials/select_classes.php') ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="container">
                                <a class="find" onclick="findAndshowClasses()">
                                    <i class='bx bx-search-alt'></i>
                                    <span>Find</span>
                                </a>
                            </div>
                            <br>
                            <hr>

                            <!-- Class Table -->
                            <div class="classes-table">
                                <table class="remove-cursor-pointer">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Class ID</th>
                                            <th scope="col">Class Name</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="class-table-body">
                                        <!-- content will come from database -->
                                    </tbody>
                                </table>
                            </div>

                            <div id="dataNotAvailable">
                                <div class="_flex-container box-hide">
                                    <div class="no-data-box">
                                        <div class="no-dataicon">
                                            <i class='bx bx-data'></i>
                                        </div>
                                        <p>No Data</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="text-danger">

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <button type="button" class="btn btn-secondary" id="prev-page-btn">Prev</button>
                                <a class="btn btn-secondary disabled" role="button" aria-disabled="true" id="page-number">1</a>
                                <button type="button" class="btn btn-secondary" id="next-page-btn">Next</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Add Class Modal -->
<div class="modal" id="addClassModal" tabindex="-1" aria-labelledby="addClassModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addClassModalLabel">Add New Class</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><i class="bx bx-x"></i></button>
            </div>
            <form id="add-class-form">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="class-name" class="form-label">Class Name</label>
                        <input type="text" class="form-control" id="class-name" name="class-name" required>
                    </div>
                    <div class="mb-3">
                        <label for="class-section" class="form-label">Class Section</label>
                        <input type="text" class="form-control" id="class-section" name="class-section" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Class</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Remove Class Modal -->
<div class="modal" id="removeClassModal" tabindex="-1" aria-labelledby="removeClassModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="removeClassModalLabel">Remove Class</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><i class="bx bx-x"></i></button>
            </div>
            <div class="modal-body">
                <strong>Are you sure you want to remove this class?</strong>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" id="remove-class-btn">Remove</button>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/class.js"></script>
<?php include('partials/_footer.php'); ?>
