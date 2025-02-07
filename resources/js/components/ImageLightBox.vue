// ImageLightbox.vue
<template>
    <div class="image-container">
        <!-- Thumbnail image that triggers lightbox -->
        <div v-if="imagePath" :style="{width}">
            <img
                :src="imagePath"
                :alt="alt"
                class="thumbnail"
                @click="openLightbox"
            >
        </div>
        <div v-else></div>


        <!-- Lightbox overlay -->
        <Transition name="fade">
            <div
                v-if="isOpen"
                class="lightbox-overlay"
                @click="closeLightbox"
            >
                <div class="lightbox-content" @click.stop>
                    <img :src="imagePath" :alt="alt" class="lightbox-image">
                    <button
                        class="close-button"
                        @click="closeLightbox"
                    >
                        ×
                    </button>
                </div>
            </div>
        </Transition>
    </div>
</template>

<script setup>
import {ref, onMounted, onUnmounted} from 'vue'

// Props definition
const props = defineProps({
    imagePath: {
        type: String,
        required: true
    },
    alt: {
        type: String,
        default: ''
    },
    width: {
        type: String,
        default: '200px'
    }
})

// State
const isOpen = ref(false)

// Methods
const openLightbox = () => {
    isOpen.value = true
    document.body.style.overflow = 'hidden' // Prevent background scrolling
}

const closeLightbox = () => {
    isOpen.value = false
    document.body.style.overflow = '' // Restore scrolling
}

// Keyboard event handler for Escape key
const handleKeydown = (event) => {
    if (event.key === 'Escape' && isOpen.value) {
        closeLightbox()
    }
}

// Lifecycle hooks
onMounted(() => {
    document.addEventListener('keydown', handleKeydown)
})

onUnmounted(() => {
    document.removeEventListener('keydown', handleKeydown)
})
</script>

<style scoped>
.image-container {
    display: inline-block;
    position: relative;
}

.thumbnail {
    max-width: 100%;
    cursor: pointer;
    transition: opacity 0.3s;
}

.thumbnail:hover {
    opacity: 0.9;
}

.lightbox-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.9);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.lightbox-content {
    position: relative;
    max-width: 90%;
    max-height: 90vh;
}

.lightbox-image {
    max-width: 100%;
    max-height: 90vh;
    object-fit: contain;
}

.close-button {
    position: absolute;
    top: -40px;
    right: 0;
    background: none;
    border: none;
    color: white;
    font-size: 30px;
    cursor: pointer;
    padding: 5px 10px;
}

.close-button:hover {
    opacity: 0.8;
}

/* Transition styles */
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
