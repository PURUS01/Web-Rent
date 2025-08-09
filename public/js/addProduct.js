document.addEventListener('DOMContentLoaded', function () {
    var citySelect = document.getElementById('city');
    var provinceSelect = document.getElementById('province');

    provinceSelect.addEventListener('change', function () {
        var province = provinceSelect.value;
        citySelect.innerHTML = '';

        if (province === 'northern') {
            addOption(citySelect, 'jaffna', 'Jaffna');
            addOption(citySelect, 'kilinochchi', 'Kilinochchi');
            addOption(citySelect, 'mannar', 'Mannar');
            addOption(citySelect, 'vavuniya', 'Vavuniya');
        } else if (province === 'north-western') {
            addOption(citySelect, 'puttalam', 'Puttalam');
            addOption(citySelect, 'kurunegala', 'Kurunegala');
        } else if (province === 'north-central') {
            addOption(citySelect, 'anuradhapura', 'Anuradhapura');
            addOption(citySelect, 'polonnaruwa', 'Polonnaruwa');
        }
        else if (province === 'central') {
            addOption(citySelect, 'kandy', 'Kandy');
            addOption(citySelect, 'matale', 'Matale');
        } else if (province === 'western') {
            addOption(citySelect, 'colombo', 'Colombo');
            addOption(citySelect, 'gampaha', 'Gampaha');
            addOption(citySelect, 'kalutara', 'Kalutara');
        } else if (province === 'eastern') {
            addOption(citySelect, 'trincomalee', 'Trincomalee');
            addOption(citySelect, 'ampara', 'Ampara');
            addOption(citySelect, 'batticaloa', 'Batticaloa');
        } else if (province === 'sabragamuwa') {
            addOption(citySelect, 'ratnapura', 'Ratnapura');
            addOption(citySelect, 'kegalle', 'Kegalle');
        } else if (province === 'southern') {
            addOption(citySelect, 'galle', 'Galle');
            addOption(citySelect, 'matara', 'Matara');
            addOption(citySelect, 'hambantota', 'Hambantota');
        } else if (province === 'uva') {
            addOption(citySelect, 'badulla', 'Badulla');
            addOption(citySelect, 'monaragala', 'Monaragala');
        }



    });

    function addOption(selectElement, value, text) {
        var option = document.createElement('option');
        option.value = value;
        option.text = text;
        selectElement.add(option);
    }
});


var roomsInput = document.getElementById('rooms');
    var bathroomsInput = document.getElementById('bathrooms');
    var priceInput = document.getElementById('price');
    var landInput = document.getElementById('land');

    roomsInput.addEventListener('input', function() {
        if (roomsInput.value < 0) {
            roomsInput.value = '';
        }
    });

    bathroomsInput.addEventListener('input', function() {
        if (bathroomsInput.value < 0) {
            bathroomsInput.value = '';
        }
    });

    priceInput.addEventListener('input', function() {
        if (priceInput.value < 0) {
            priceInput.value = '';
        }
    });

    landInput.addEventListener('input', function() {
        if (landInput.value < 0) {
            landInput.value = '';
        }
    });





document.addEventListener('DOMContentLoaded', function() {
    var method=document.getElementById('method');
    var categorySelect = document.getElementById('category');

    var landDiv=document.getElementById('land-div');
    var bathDiv=document.getElementById('bath-div');
    var roomDiv=document.getElementById('room-div');;
    var rentTypeDiv=document.getElementById('rent-type');
    var partyDiv=document.getElementById('party-div');
    var vehicleDiv=document.getElementById('vehicle-div');


     landDiv.style.display='none';
     vehicleDiv.style.display='none';
     partyDiv.style.display='none';
     roomDiv.style.display='none';
     rentTypeDiv.style.display='none';
     bathDiv.style.display='none';

     method.addEventListener('change',function(){




    categorySelect.addEventListener('change', function() {
        var selectedCategory = categorySelect.value;
        if (selectedCategory === 'vehicle') {

            vehicleDiv.style.display='block';

        } else {

            vehicleDiv.style.display='none';

        }

        if(selectedCategory === 'house'){
            bathDiv.style.display='block';
            roomDiv.style.display='block';
        }
        else{
            bathDiv.style.display='none';
            roomDiv.style.display='none';
        }

        if(selectedCategory === 'land'){
            landDiv.style.display='block';
        }
        else{
            landDiv.style.display='none';
        }

        if(selectedCategory === 'daily-needs'){
            rentTypeDiv.style.display='block';
        }
        else{
            rentTypeDiv.style.display='none';
        }

        if(selectedCategory === 'any-others'){
            partyDiv.style.display='block';

        }
        else{
            partyDiv.style.display='none';
        }
    });

});
});

