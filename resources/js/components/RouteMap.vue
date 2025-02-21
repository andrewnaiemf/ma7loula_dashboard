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
            carMarker: null,
            animationFrame: null,
            startTime: null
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
        if (this.carMarker) {
            this.carMarker.setMap(null);
        }
    },
    methods: {
        loadGoogleMapsScript() {
            if (!window.google) {
                const script = document.createElement('script');
                script.src = `https://maps.googleapis.com/maps/api/js?key=${this.apiKey}&libraries=geometry`;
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

            // Create car marker
            this.carMarker = new google.maps.Marker({
                map: this.map,
                position: this.startLocation,
                icon: {
                    path: 'M 25,10 L 30,10 L 30,15 L 25,15 z', // Simple car shape
                    fillColor: '#2196F3',
                    fillOpacity: 1,
                    strokeColor: '#ffffff',
                    strokeWeight: 1,
                    scale: 1.5,
                    anchor: new google.maps.Point(27.5, 12.5)
                }
            });

            // Start animation
            this.animateCar();
        },
        animateCar() {
            const duration = 3000; // Animation duration in milliseconds
            const start = performance.now();
            this.startTime = start;

            const animate = (currentTime) => {
                const elapsed = currentTime - this.startTime;
                const progress = Math.min(elapsed / duration, 1);

                // Use easing function for smoother animation
                const easedProgress = this.easeInOutCubic(progress);

                const position = google.maps.geometry.spherical.interpolate(
                    this.startLocation,
                    this.endLocation,
                    easedProgress
                );

                // Calculate heading for car rotation
                if (progress < 1) {
                    const heading = google.maps.geometry.spherical.computeHeading(
                        position,
                        this.endLocation
                    );

                    // Update car icon with rotation
                    const icon = this.carMarker.getIcon();
                    icon.rotation = heading;
                    this.carMarker.setIcon(icon);
                }

                this.carMarker.setPosition(position);

                if (progress < 1) {
                    this.animationFrame = requestAnimationFrame(animate);
                } else {
                    // Animation complete, restart after delay
                    setTimeout(() => {
                        this.carMarker.setPosition(this.startLocation);
                        this.startTime = performance.now();
                        this.animationFrame = requestAnimationFrame(animate);
                    }, 1000);
                }
            };

            this.animationFrame = requestAnimationFrame(animate);
        },
        easeInOutCubic(t) {
            return t < 0.5
                ? 4 * t * t * t
                : 1 - Math.pow(-2 * t + 2, 3) / 2;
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
