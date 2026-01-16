var generalClassFormData;
var classInfoFormData;
var editing = false;
var editingClassId = "";
var preEditedClassData;
var postEditedClassData;

// page settings
var beginIndex = 0;
var limit = 10;
var counter = 1;

document.addEventListener('DOMContentLoaded', function() {
    showClasses();
});

document.getElementById('addClassButton').addEventListener('click', function() {
    editing = false;
    cleanClassForm();
});

document.getElementById("add_class_dropdown").addEventListener("click", function() {
    editing = false;
    cleanClassForm();
});

document.getElementById("remove-class-jumbo-btn").addEventListener("click", function() {
    document.querySelector(".remove_class_id").value = "";
});

document.getElementById("remove_class_dropdown").addEventListener("click", function() {
    document.querySelector(".remove_class_id").value = "";
});

(() => {
    'use strict';

    let gClassInfoBtn = document.getElementById("general-class-info-btn");
    let genClassForm = document.querySelector('#general-class-form');

    gClassInfoBtn.addEventListener('click', event => {
        validateClassForm();
        event.preventDefault();
        event.stopPropagation();
    }, false);

    function validateClassForm() {
        if (genClassForm.checkValidity()) {
            const formElement = document.querySelector('#general-class-form');
            const formData = new FormData(formElement);

            generalClassFormData = formData;

            // Using jQuery to hide the modal
            $("#addClassModal").modal("hide");
            $("#classInfoModal").modal("show");
        } else {
            genClassForm.classList.add('was-validated');
        }
    }

    const classInfoBtn = document.getElementById('class-info-btn');
    const classInfoForm = document.querySelector('#class-info-form');

    classInfoBtn.addEventListener('click', event => {
        validateClassInfoForm();
        event.preventDefault();
        event.stopPropagation();
    }, false);

    function validateClassInfoForm() {
        if (classInfoForm.checkValidity()) {
            const formElement = document.querySelector('#class-info-form');
            classInfoFormData = Object.fromEntries(new FormData(formElement).entries());

            const formData = new FormData(formElement);
            classInfoFormData = formData;

            // Using jQuery to hide the modal
            $("#classInfoModal").modal("hide");
            $("#confirmClassModal").modal("show");
        } else {
            classInfoForm.classList.add('was-validated');
        }
    }

    const confirmClassBtn = document.getElementById('confirm-class-btn');
    const confirmClassForm = document.querySelector('#confirm-class-form');

    confirmClassBtn.addEventListener('click', event => {
        const fullClassFormData = new FormData();

        for (const [key, value] of generalClassFormData.entries()) {
            fullClassFormData.append(key, value);
        }

        for (const [key, value] of classInfoFormData.entries()) {
            fullClassFormData.append(key, value);
        }

        if (!editing) {
            sendClassDataToServer(fullClassFormData);
        } else {
            let myToast = new bootstrap.Toast(document.getElementById('liveClassToast'));
            let liveClassToast = document.getElementById("liveClassToast");

            if (areClassDataEqual(fullClassFormData, preEditedClassData)) {
                liveClassToast.style.backgroundColor = "#BBF7D0";
                liveClassToast.style.color = 'green';
                document.getElementById('toast-class-alert-message').innerHTML = "Nothing edited!";
                $('#addClassModal').modal('hide');
                myToast.show();
            } else {
                postEditedClassData = fullClassFormData;
                postEditedClassData.append('id', preEditedClassData.get('id'));

                $('#confirmClassModal').modal("hide");
                $("#editClassConfirmationModal").modal("show");
            }

            editClassById(editingClassId);
            cleanClassForm();
        }
    }, false);

    document.getElementById("confirm-edit-class-btn").addEventListener('click', event => {
        let myToast = new bootstrap.Toast(document.getElementById('liveClassToast'));
        let liveClassToast = document.getElementById("liveClassToast");

        fetch("../assets/editClass.php", {
            method: 'POST',
            body: postEditedClassData,
        })
        .then(response => response.text())
        .then(data => {
            if (data.indexOf("success") !== -1) {
                liveClassToast.style.backgroundColor = "#BBF7D0";
                liveClassToast.style.color = 'green';
                document.getElementById('toast-class-alert-message').innerHTML = "Class edited successfully";
                cleanClassForm();
            } else {
                liveClassToast.style.backgroundColor = "#FECDD3";
                liveClassToast.style.color = 'red';
                document.getElementById('toast-class-alert-message').innerHTML = data;
                $("#classInfoModal").modal("show");
            }
            myToast.show();
        })
        .catch(error => {
            console.error("Error:", error);
        });

        $("#editClassConfirmationModal").modal("hide");
        showClasses();
    }, false);

    function showClasses() {
        console.log("Showing classes...");
        fetch('../assets/fetchClasses.php')
            .then(response => response.json())
            .then(data => {
                // Populate your class list here
            })
            .catch(error => console.error("Error fetching classes:", error));
    }

    function sendClassDataToServer(formData) {
        fetch("../assets/addClass.php", {
            method: 'POST',
            body: formData,
        })
        .then(response => response.text())
        .then(data => {
            if (data.indexOf("success") !== -1) {
                let myToast = new bootstrap.Toast(document.getElementById('liveClassToast'));
                let liveClassToast = document.getElementById("liveClassToast");
                liveClassToast.style.backgroundColor = "#BBF7D0";
                liveClassToast.style.color = 'green';
                document.getElementById('toast-class-alert-message').innerHTML = "Class added successfully!";
                myToast.show();
                showClasses();
            } else {
                let myToast = new bootstrap.Toast(document.getElementById('liveClassToast'));
                let liveClassToast = document.getElementById("liveClassToast");
                liveClassToast.style.backgroundColor = "#FECDD3";
                liveClassToast.style.color = 'red';
                document.getElementById('toast-class-alert-message').innerHTML = data;
                myToast.show();
            }
        })
        .catch(error => console.error("Error adding class:", error));
    }

    function cleanClassForm() {
        document.querySelector('#general-class-form').reset();
        document.querySelector('#class-info-form').reset();
        editing = false;
    }

    function areClassDataEqual(formData, comparisonData) {
        return JSON.stringify([...formData.entries()]) === JSON.stringify([...comparisonData.entries()]);
    }
})();
