import asyncio
from bleak import BleakScanner

MAC_ADDRESSES = ["99:99:99:99:99:99","00:11:22:33:44:66"]
WINDOW_SIZE=30
RSSI_VALUE = {}
DISTANCE = {}

class MovingAverageFilter:
    def __init__(self, window_size):
        self.window_size = window_size
        self.buffer = []

    def update(self, value):
        self.buffer.append(value)
        if len(self.buffer) > self.window_size:
            self.buffer.pop(0)

    def get_average(self):
        if len(self.buffer) == 0:
            return 0
        return sum(self.buffer) / len(self.buffer)

filter = MovingAverageFilter(WINDOW_SIZE)

async def callback(device, advertisement_data):
    if device.address in MAC_ADDRESSES:
        rssi = advertisement_data.rssi
        filter.update(rssi)
        RSSI_VALUE[device.address] = round(filter.get_average(),1)


async def scan():
    scanner = BleakScanner()
    scanner.register_detection_callback(callback)
    await scanner.start()

async def getDistance():
    a = -60     # 距离1米处的信号衰减
    n = 2.0   # 环境因素因子
    for address in MAC_ADDRESSES:
        DISTANCE[address] = round(10 ** ((a - RSSI_VALUE[address]) / (10 * n)),2)   

async def main():
    while True:
        await scan()
        await asyncio.sleep(20)
        for address in MAC_ADDRESSES:
            print("Device %s , RSSI: %d" % (address, RSSI_VALUE[address]))
        print("-----------------------------------------------------")
        
asyncio.run(main())

#backup 2
"""
import asyncio
from bleak import BleakScanner

MAC_ADDRESSES = ["99:99:99:99:99:99", "00:11:22:33:44:66"]
WINDOW_SIZE = 30
RSSI_VALUE = {}
DISTANCE = {}

class MovingAverageFilter:
    def __init__(self, window_size):
        self.window_size = window_size
        self.buffer = []

    def update(self, value):
        self.buffer.append(value)
        if len(self.buffer) > self.window_size:
            self.buffer.pop(0)

    def get_average(self):
        if len(self.buffer) == 0:
            return 0
        return sum(self.buffer) / len(self.buffer)

filter = MovingAverageFilter(WINDOW_SIZE)

async def callback(device, advertisement_data):
    if device.address in MAC_ADDRESSES:
        rssi = advertisement_data.rssi
        filter.update(rssi)
        RSSI_VALUE[device.address] = round(filter.get_average(),1)
        distance = round(10 ** ((-60 - RSSI_VALUE[device.address]) / (10 * 2.0)), 2)
        DISTANCE[device.address] = distance
        print("Device %s, RSSI: %d, Distance: %f" % (device.address, RSSI_VALUE[device.address], distance))

async def scan():
    scanner = BleakScanner()
    scanner.register_detection_callback(callback)
    await scanner.start()

async def main():
    while True:
        await scan()
        await asyncio.sleep(20)

asyncio.run(main())



"""

    
#backup 3
"""
import asyncio
import time
from bleak import BleakScanner

MAC_ADDRESSES = ["99:99:99:99:99:99", "00:11:22:33:44:66"]
WINDOW_SIZE = 30
RSSI_VALUE = {}

class MovingAverageFilter:
    def __init__(self, window_size):
        self.window_size = window_size
        self.buffer = []

    def update(self, value):
        self.buffer.append(value)
        if len(self.buffer) > self.window_size:
            self.buffer.pop(0)

    def get_average(self):
        if len(self.buffer) == 0:
            return 0
        return sum(self.buffer) / len(self.buffer)

async def get_rssi():
    for address in MAC_ADDRESSES:
        filter = MovingAverageFilter(WINDOW_SIZE)
        devices = await BleakScanner.discover()
        for d in devices:
            if address == d.address:
                filter.update(d.rssi)
                RSSI_VALUE[address] = filter.get_average()
                print("Device %s, RSSI: %d" % (address, RSSI_VALUE[address]))
    print("-------------------------------------------------")

while True:
    asyncio.run(get_rssi())
    time.sleep(1)


"""

#backup 4
"""
import asyncio
import time
from bleak import BleakScanner

MAC_ADDRESSES = ["99:99:99:99:99:99", "00:11:22:33:44:66"]
WINDOW_SIZE = 10
RSSI_VALUE = {}

class MovingAverageFilter:
    def __init__(self, window_size):
        self.window_size = window_size
        self.buffer = []

    def update(self, value):
        self.buffer.append(value)
        if len(self.buffer) > self.window_size:
            self.buffer.pop(0)

    def get_average(self):
        if len(self.buffer) == 0:
            return 0
        print(self.buffer)
        return sum(self.buffer) / len(self.buffer)

async def get_rssi():
    for address in MAC_ADDRESSES:
        filter = MovingAverageFilter(WINDOW_SIZE)
    devices = await BleakScanner.discover()
    for d in devices:
        for address in MAC_ADDRESSES:
            if address == d.address:
                filter = RSSI_VALUE.get(address, MovingAverageFilter(WINDOW_SIZE))
                filter.update(d.rssi)
                RSSI_VALUE[address] = filter
    for address in MAC_ADDRESSES:
        filter = RSSI_VALUE.get(address, MovingAverageFilter(WINDOW_SIZE))
        print("Device %s, RSSI: %d" % (address, filter.get_average()))
    print("-------------------------------------------------")


while True:
    asyncio.run(get_rssi())
    #for address in MAC_ADDRESSES:
        #print("Device %s, RSSI: %d" % (address, RSSI_VALUE[address]))
    print("-------------------------------------------------")


"""

#backup 4
"""
import asyncio
import time
from bleak import BleakScanner

addresses = ["99:99:99:99:99:99", "00:11:22:33:44:66"]
rssi_buffers = {address: [] for address in addresses}
rssi_value = {address: [] for address in addresses}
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
                rssi_buffers[address].append(d.rssi)


while True:
    asyncio.run(get_rssi())
    for address, buffer in rssi_buffers.items():
        if len(buffer) >= window_size:
            filtered_rssi = moving_average_filter(buffer, window_size)
            rssi_value[address] = filtered_rssi[-1]
            rssi_buffers[address] = buffer[-window_size:]
    print("Address\t\tFiltered RSSI")
    for address in addresses:
        print(f"{address}\t{rssi_value[address]}")
        print("------------------------------------------")
    time.sleep(1)

"""