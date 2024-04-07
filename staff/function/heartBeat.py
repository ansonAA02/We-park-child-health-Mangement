import asyncio
from bleak import BleakScanner, BleakClient
from flask import Flask, jsonify
from flask_cors import CORS

app = Flask(__name__)
CORS(app)




async def discover_devices():
    devices = await BleakScanner.discover()
    return devices


async def connect_and_get_heart_rate(mac_address):
    try:
        async with BleakClient(mac_address) as client:
            # Connect to device
            print(f"Connect to device  ({mac_address})...")
            # Get heart rate service
            services = await client.get_services()
            heart_rate_service = None
            for service in services:
                if service.uuid == "0000180d-0000-1000-8000-00805f9b34fb":
                    heart_rate_service = service
                    break
            if not heart_rate_service:
                return "Heart rate service not found"

            # Get heart rate measurement characteristics
            characteristics = heart_rate_service.characteristics
            heart_rate_characteristic = None
            for characteristic in characteristics:
                if characteristic.uuid == "00002a37-0000-1000-8000-00805f9b34fb":
                    heart_rate_characteristic = characteristic
                    break
            if not heart_rate_characteristic:
                return "Heart rate measurement feature not found"

            # Subscribe to a feature to receive heart rate data
            await client.start_notify(
                heart_rate_characteristic.uuid,
                lambda sender, data: notification_handler(sender, data, mac_address),
            )

            # Wait for notification
            while True:
                await asyncio.sleep(10)  #Read heart rate data for 10 seconds

    except Exception as e:
        return f"connection error: {e}"

data = {}


def notification_handler(sender, received_data, mac_address):
    global data
    if received_data and len(received_data) >= 2:
        heart_rate = received_data[1]
        data = {"mac_address": mac_address, "heart_rate": heart_rate}
        print(f"{mac_address} Heart rate:{heart_rate} bpm")

@app.route("/api/get_heart_rate/<mac_address>")
async def get_heart_rate_api(mac_address):
    result = await connect_and_get_heart_rate(mac_address)
    return jsonify(data)


if __name__ == "__main__":
    app.run(debug=True, host="127.0.0.1", port=5000)
