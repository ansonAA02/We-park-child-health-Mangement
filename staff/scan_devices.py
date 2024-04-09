import asyncio
import json
from bleak import BleakScanner

async def scan_devices():
    devices = await BleakScanner.discover()
    devices_list = []
    for device in devices:
        devices_list.append({"mac": device.address, "name": device.name})
    print(json.dumps(devices_list, indent=4))

if __name__ == "__main__":
    asyncio.run(scan_devices())
