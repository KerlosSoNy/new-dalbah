import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import { useEffect, useRef } from 'react';
import { MapContainer, Marker, Popup, TileLayer } from 'react-leaflet';

// Fix for default marker icon in React-Leaflet
const defaultIcon = L.icon({
    iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
    shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41],
});

interface MapProps {
    latitude?: number;
    longitude?: number;
    address?: string;
    className?: string;
    draggable?: boolean;
    scrollWheelZoom?: boolean;
    doubleClickZoom?: boolean;
    zoom?: number;
}

export default function Map({
    latitude = 24.7136,
    longitude = 46.6753,
    address,
    className = '',
    draggable = false,
    scrollWheelZoom = false,
    doubleClickZoom = false,
    zoom = 13,
}: MapProps) {
    const mapRef = useRef<L.Map | null>(null);

    useEffect(() => {
        if (mapRef.current) {
            // Update the map center when coordinates change
            mapRef.current.setView([latitude, longitude], mapRef.current.getZoom());
        }
    }, [latitude, longitude]);

    return (
        <div className={className}>
            <MapContainer
                center={[latitude, longitude]}
                zoom={zoom}
                style={{ height: '100%', width: '100%', borderRadius: '13px' }}
                ref={mapRef}
                dragging={draggable}
                scrollWheelZoom={scrollWheelZoom}
                doubleClickZoom={doubleClickZoom}
                touchZoom={false}
                boxZoom={false}
                keyboard={false}
            >
                <TileLayer
                    attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
                />
                <Marker
                    position={[latitude, longitude]}
                    icon={defaultIcon}
                    eventHandlers={{
                        click: () => {
                            window.open(`https://www.google.com/maps?q=${latitude},${longitude}`, '_blank');
                        },
                    }}
                >
                    {address && (
                        <Popup>
                            <div className="p-2">
                                <p className="text-sm font-semibold text-gray-800">{address}</p>
                                {/* <button
                                    onClick={() => window.open(`https://www.google.com/maps?q=${latitude},${longitude}`, '_blank')}
                                    className="mt-0 rounded bg-blue-500 px-3 py-1 text-xs text-white hover:bg-blue-600"
                                >
                                    Open in Google Maps
                                </button> */}
                            </div>
                        </Popup>
                    )}
                </Marker>
            </MapContainer>
        </div>
    );
}
