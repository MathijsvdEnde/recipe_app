
document.addEventListener('DOMContentLoaded', function () {

    document.getElementById('dropdownButton').addEventListener('click', function(){
        document.getElementById('dropdownList').classList.toggle('hidden');
    });


    const addButton = document.querySelector(".addRow");

    addButton.addEventListener("click", function() {
        let row = document.querySelector(".ingredient-row");
        let newRow = row.cloneNode(true);
        newRow.querySelectorAll("input").forEach(input => { input.value = "";});
        newRow.querySelectorAll("select").forEach(select => {
            select.selectedIndex = 0;
        });
        
        
        let previewRow = document.querySelector(".newRowPreview");
        previewRow.parentNode.insertBefore(newRow, previewRow);

        addMeasurements();
        addRemovebuttonsEventListeners();
    });


    const addRemovebuttonsEventListeners = () => {

        document.querySelectorAll(".removeRow").forEach(removeButton => {
            // BUG: add button cant create a new row anymore when all rows are removed
            removeButton.addEventListener("click", function() {
                removeButton.parentNode.remove();
            });

            removeButton.addEventListener("mouseover", function() {
                removeButton.classList.add("fa-trash-arrow-up");
                removeButton.classList.remove("fa-trash");
            });

            removeButton.addEventListener("mouseout", function() {
                removeButton.classList.remove("fa-trash-arrow-up");
                removeButton.classList.add("fa-trash");
            });

        });
    }

    addRemovebuttonsEventListeners();


    const addMeasurements = () => {
        document.querySelectorAll('.ingredient-row').forEach(row => {
            const select = row.querySelector('.select-ingredient');
            const measurementInput = row.querySelector('.measurement-input');

            function updateMeasurement() {
                const selectedOption = select.options[select.selectedIndex];
                measurementInput.value = selectedOption.dataset.measurement || '';
            }

            updateMeasurement();
            select.addEventListener('change', updateMeasurement);
        });
    }

    addMeasurements();

});