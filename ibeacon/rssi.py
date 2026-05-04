import asyncio
from threading import Thread
from bleak import BleakScanner, BleakClient
from flask import Flask, jsonify
from flask_cors import CORS
import math

app = Flask(__name__)
CORS(app)

device_name = "HUAWEI Band HR-D5B"
data = {}
sensorName = "sensor2"
rssiData = {sensorName: {}}
mac_addresses = ["C8:06:E2:3C:DD:5B","C8:06:E2:3A:57:6D","C8:06:E2:3C:23:4C"]
connected_address = []


def advertisementCallback(device, advertisement_data):
    global rssiData
    device_address = device.address
    if device_address in mac_addresses:
        print(advertisement_data)
        if advertisement_data.tx_power is not None:
            distance = calculate_distance(
                advertisement_data.rssi, advertisement_data.tx_power
            )
        else:
            distance = 150
        if device_address not in connected_address:
            connected_address.append(device_address)
        
        print(connected_address)
        if rssiData.get(sensorName) is None:
            rssiData[sensorName] = {}

        if rssiData.get(sensorName).get(device_address) is None:
            rssiData[sensorName].update({device_address: {}})

        rssiData[sensorName][device_address] = distance

        print(rssiData)


def calculate_distance(rssi, tx_power):
    path_loss_exponent = 2
    a = tx_power - rssi
    return math.pow(10, a / (10 * path_loss_exponent))


async def scan_devices():
    while True:
        print("scanning advertisement Data")
        scanner = BleakScanner(
            detection_callback=lambda device, advertisement_data: advertisementCallback(
                device,
                advertisement_data,
            )
        )
        await scanner.start()
  
        await asyncio.sleep(50)


@app.route("/api/rssi")
async def get_rssi():
    return jsonify(rssiData)


def run_flash():
    app.run(debug=False,host="0.0.0.0",port=5001)


async def main():
    server_thread = Thread(target=run_flash)
    server_thread.start()
    await scan_devices()


if __name__ == "__main__":
    asyncio.run(main())