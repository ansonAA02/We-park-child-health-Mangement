import asyncio
from bleak import BleakScanner

MAC_ADDRESSES = ["99:99:99:99:99:99","00:11:22:33:44:66"]
WINDOW_SIZE=30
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

async def main():
    while True:
        await scan()
        await asyncio.sleep(20)
        for address in MAC_ADDRESSES:
            print("Device %s , RSSI: %d" % (address, RSSI_VALUE[address]))
        print("-----------------------------------------------------")
asyncio.run(main())

    
