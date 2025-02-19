<template>
    <div>
        <GoogleMap
            class="border rounded-lg overflow-hidden"
            style="width: 100%; height: 500px"
            :center="currentLocation"
            :zoom="18"
            :scrollwheel="true"
            :api-key="apiKey"
            :clickableIcons="false"
            @click="updateLocation"
        >
            <Marker
                @dragend="updateLocation"
                :options="{
                    position: currentLocation,
                    draggable: true,
                    crossOnDrag: false
                }"
            />
            <slot></slot>
        </GoogleMap>
    </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue';
import { GoogleMap, Marker } from 'vue3-google-map';

const props = defineProps({
    apiKey: {
        type: String,
        required: false,
        default: 'AIzaSyAg5ydHy4SFZSKVU-Z6p_TAnqKypZys6ME'
    },
    modelValue: {
        type: Object,
        default: () => ({
            lat: null,
            lon: null,
        })
    },
    lat: {
        type: [String, Number],
        default: '30.033333'
    },
    lng: {
        type: [String, Number],
        default: '31.233334'
    },
    disableDrag: {
        type: [Boolean],
        default: false,
    }
});


const emit = defineEmits(['update:modelValue']);

// Update the updateLocation function
const updateLocation = (e) => {
    if (props.disableDrag) {
        return;
    }
    let newLat, newLng;

    if (e.latitude && e.longitude) {
        newLat = e.latitude;
        newLng = e.longitude;
    } else {
        newLat = e.latLng.lat();
        newLng = e.latLng.lng();
    }

    const newLocation = {
        lat: newLat,
        lng: newLng
    };

    currentLocation.value = newLocation;
    props.modelValue.lat = newLat;
    props.modelValue.lon = newLng;
    console.log('welcome: ', props.modelValue)
    emit('update:modelValue', {lat: newLat, lon: newLng});
};

const currentLocation = ref({
    lat: Number(props.lat),
    lng: Number(props.lng)
});



const showError = (error) => {
    const mapErrors = document.getElementById('mapErrors');
    if (!mapErrors) return;

    switch(error.code) {
        case error.PERMISSION_DENIED:
            mapErrors.innerHTML = 'User denied the request for Geolocation.';
            break;
        case error.POSITION_UNAVAILABLE:
            mapErrors.innerHTML = 'Location information is unavailable.';
            break;
        case error.TIMEOUT:
            mapErrors.innerHTML = 'The request to get user location timed out.';
            break;
        case error.UNKNOWN_ERROR:
            mapErrors.innerHTML = 'An unknown error occurred.';
            break;
    }
};

// const getUserLocation = () => {
//     if (!navigator.geolocation) {
//         const mapErrors = document.getElementById('mapErrors');
//         if (mapErrors) {
//             mapErrors.innerHTML = 'Geolocation is not supported by this browser.';
//         }
//         return;
//     }
//
//     navigator.geolocation.getCurrentPosition(
//         (position) => {
//             const { latitude, longitude } = position.coords;
//             currentLocation.value = {
//                 lat: latitude,
//                 lng: longitude
//             };
//             updateMetaTags(latitude, longitude);
//             emit('update:location', currentLocation.value);
//         },
//         showError
//     );
// };

// Watch for prop changes
watch(() => props.lat, (newLat) => {
    if (newLat) {
        currentLocation.value.lat = Number(newLat);
    }
});

watch(() => props.lng, (newLng) => {
    if (newLng) {
        currentLocation.value.lng = Number(newLng);
    }
});

// Initialize geolocation on mount
// onMounted(() => {
//     getUserLocation();
// });
</script>
