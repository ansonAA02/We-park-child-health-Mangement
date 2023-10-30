import asyncio
import time
from bleak import BleakScanner

# Define the BLE device addresses and their known locations
devices = {
    "11:11:11:11:11:11": None,
    "00:11:22:33:44:55": (0, 0),
    "00:11:22:33:44:66": (0, 1),
    "99:99:99:99:99:99": (1, 0)
}

# Define the path loss model parameters
n = 2.0  # Path loss exponent
d0 = 1.0  # Reference distance
tx_power = -80  # Transmit power in dBm

# Define the RSSI buffer and filtered RSSI buffer for each device
rssi_buffers = {address: [] for address in devices}
filtered_rssi_buffers = {address: [] for address in devices}
window_size = 1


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
        if d.address in rssi_buffers:
            rssi_buffers[d.address].append(d.rssi)


def estimate_distance(rssi):
    return d0 * 10 ** ((tx_power - rssi) / (10 * n))


while True:
    asyncio.run(get_rssi())
    for address, buffer in rssi_buffers.items():
        if len(buffer) >= window_size:
            filtered_rssi = moving_average_filter(buffer, window_size)
            filtered_rssi_buffers[address] = filtered_rssi[-1]
            rssi_buffers[address] = buffer[-window_size:]
            
    if all(filtered_rssi_buffers.values()):
        distances = [estimate_distance(rssi) for rssi in filtered_rssi_buffers.values()]
        x1, y1 = devices["00:11:22:33:44:55"]
        x2, y2 = devices["00:11:22:33:44:66"]
        x3, y3 = devices["99:99:99:99:99:99"]
        r1, r2, r3 = distances[0], distances[1], distances[2]
        A = 2 * (x2 - x1)
        B = 2 * (y2 - y1)
        C = r1**2 - r2**2 - x1**2 + x2**2 - y1**2 + y2**2
        D = 2 * (x3 - x2)
        E = 2 * (y3 - y2)
        F = r2**2 - r3**2 - x2**2 + x3**2 - y2**2 + y3**2
        if (E*A - B*D) == 0:
            x, y = None, None
        else:
            x = (C*E - F*B) / (E*A - B*D)
            y = (C*D - A*F) / (B*D - A*E)
        devices["11:11:11:11:11:11"] = (x, y)
        if x is not None and y is not None:
            print(f"Target location: ({x}, {y})")
    time.sleep(1)
