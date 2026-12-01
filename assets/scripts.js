function easyGoogleMapsInitCallback() {

	const maps = document.getElementsByClassName('easy-google-maps');
	for (let index = 0; index < maps.length; index++) {

		const mapDiv = maps[index];
		const position = {
			lat: parseFloat(mapDiv.dataset.latitude),
			lng: parseFloat(mapDiv.dataset.longitude)
		};
		const zoom = parseInt(mapDiv.dataset.zoom || 8, 10);
		const styles = mapDiv.dataset.styles ? JSON.parse(mapDiv.dataset.styles) : [];
		const pin = mapDiv.dataset.pin ? JSON.parse(mapDiv.dataset.pin) : null;

		const map = new google.maps.Map(mapDiv, {
			center: position,
			zoom: zoom,
			styles: styles
		});

		const markerOptions = { position: position, map: map };

		if (pin) {
			markerOptions.icon = {
				url: pin.src,
				scaledSize: new google.maps.Size(pin.width, pin.height)
			};
		}

		new google.maps.Marker(markerOptions);

	}

}
