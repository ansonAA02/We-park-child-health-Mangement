import asyncio
import time
from bleak import BleakScanner

addresses = ["99:99:99:99:99:99", "00:11:22:33:44:66"]
rssi_buffer = {address: [] for address in addresses}
window_size = 5


def moving_average_filter(data, window_size):
    filtered_data = []
    for i in range(len(data)):
        if i < window_size:
            filtered_data.append(sum(data[:i+1]) / (i+1))
        else:
            filtered_data.append(sum(data[i-window_size+1:i+1]) / window_size)
    return filtered_data


async def get_rssi():
    devices = await BleakScanner.discover()
    for d in devices:
        for address in addresses:
            if address == d.address:
                rssi_buffer[address].append(d.rssi)


while True:
    asyncio.run(get_rssi())
    for address, buffer in rssi_buffer.items():
        if len(buffer) >= window_size:
            filtered_rssi = moving_average_filter(buffer, window_size)
            print(f"Address: {address}, RSSI: {filtered_rssi}")
            rssi_buffer[address] = buffer[-window_size:]
    time.sleep(1)
