<!-- RouteMap.vue -->
<template>
    <div class="map-container" ref="mapContainer"></div>
</template>

<script>
export default {
    name: 'RouteMap',
    props: {
        startLocation: {
            type: Object,
            required: true,
            validator: prop => {
                return prop.lat !== undefined && prop.lng !== undefined;
            }
        },
        endLocation: {
            type: Object,
            required: true,
            validator: prop => {
                return prop.lat !== undefined && prop.lng !== undefined;
            }
        },
        apiKey: {
            type: String,
            required: false,
            default: 'AIzaSyAg5ydHy4SFZSKVU-Z6p_TAnqKypZys6ME'
        }
    },
    data() {
        return {
            map: null,
            path: null,
            markers: [],
            animationDots: [],
            animationFrame: null
        };
    },
    mounted() {
        this.loadGoogleMapsScript();
    },
    beforeDestroy() {
        if (this.animationFrame) {
            cancelAnimationFrame(this.animationFrame);
        }
        // Clean up markers
        this.markers.forEach(marker => marker.setMap(null));
        if (this.path) {
            this.path.setMap(null);
        }
        this.animationDots.forEach(dot => dot.setMap(null));
    },
    methods: {
        loadGoogleMapsScript() {
            if (!window.google) {
                const script = document.createElement('script');
                script.src = `https://maps.googleapis.com/maps/api/js?key=${this.apiKey}`;
                script.async = true;
                script.defer = true;
                script.onload = () => {
                    this.initMap();
                };
                document.head.appendChild(script);
            } else {
                this.initMap();
            }
        },
        initMap() {
            const bounds = new google.maps.LatLngBounds();
            bounds.extend(this.startLocation);
            bounds.extend(this.endLocation);

            this.map = new google.maps.Map(this.$refs.mapContainer, {
                zoom: 12,
                center: bounds.getCenter(),
                mapTypeId: google.maps.MapTypeId.ROADMAP,
                styles: [
                    {
                        featureType: 'all',
                        elementType: 'geometry',
                        stylers: [{ lightness: 20 }]
                    },
                    {
                        featureType: 'road',
                        elementType: 'geometry',
                        stylers: [{ visibility: 'simplified' }]
                    }
                ]
            });

            this.map.fitBounds(bounds);

            // Add markers
            const startMarker = new google.maps.Marker({
                position: this.startLocation,
                map: this.map,
                title: 'Start',
                icon: {
                    path: google.maps.SymbolPath.CIRCLE,
                    scale: 8,
                    fillColor: '#4CAF50',
                    fillOpacity: 1,
                    strokeColor: '#ffffff',
                    strokeWeight: 2
                }
            });

            const endMarker = new google.maps.Marker({
                position: this.endLocation,
                map: this.map,
                title: 'End',
                icon: {
                    path: google.maps.SymbolPath.CIRCLE,
                    scale: 8,
                    fillColor: '#F44336',
                    fillOpacity: 1,
                    strokeColor: '#ffffff',
                    strokeWeight: 2
                }
            });

            this.markers = [startMarker, endMarker];

            // Draw the path
            this.path = new google.maps.Polyline({
                path: [this.startLocation, this.endLocation],
                geodesic: true,
                strokeColor: '#2196F3',
                strokeOpacity: 0.8,
                strokeWeight: 3
            });

            this.path.setMap(this.map);

            // Start animation
            this.animateDots();
        },
        animateDots() {
            const numDots = 5;
            const duration = 3000; // Animation duration in milliseconds
            const start = performance.now();

            // Create dots if they don't exist
            if (this.animationDots.length === 0) {
                for (let i = 0; i < numDots; i++) {
                    const dot = new google.maps.Marker({
                        map: this.map,
                        icon: {
                            path: google.maps.SymbolPath.CIRCLE,
                            scale: 4,
                            fillColor: '#FFFFFF',
                            fillOpacity: 0.8,
                            strokeColor: '#2196F3',
                            strokeWeight: 2
                        }
                    });
                    this.animationDots.push(dot);
                }
            }

            const animate = (currentTime) => {
                const elapsed = currentTime - start;
                const progress = (elapsed % duration) / duration;

                this.animationDots.forEach((dot, index) => {
                    const dotProgress = (progress + index / numDots) % 1;
                    const position = google.maps.geometry.spherical.interpolate(
                        this.startLocation,
                        this.endLocation,
                        dotProgress
                    );
                    dot.setPosition(position);
                });

                this.animationFrame = requestAnimationFrame(animate);
            };

            this.animationFrame = requestAnimationFrame(animate);
        }
    }
};
</script>

<style scoped>
.map-container {
    width: 100%;
    height: 400px;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}
</style>
