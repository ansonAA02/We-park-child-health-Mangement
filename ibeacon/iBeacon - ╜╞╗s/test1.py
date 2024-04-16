import asyncio
import time
import math
from bleak import BleakClient, BleakScanner
import numpy as np

addresses = ["99:99:99:99:99:99","00:11:22:33:44:55","00:11:22:33:44:66"]
rssi = {}
distance = {}

async def get_rssi(addresses):
    devices = await BleakScanner.discover()
    for d in devices:
        for address in addresses:
            if address == d.address:
                #print(d.address+" : "+ str(d.rssi))
                rssi[address] = d.rssi
            

def rssi_to_distance(rssi, a, n):
    distance = 10 ** ((a - rssi) / (10 * n))
    return distance

async def cal_distance():
    a = -60     # 距离1米处的信号衰减
    n = 2.0    # 环境因素因子
    if len(rssi) == 3:
        distance[addresses[0]] = round(rssi_to_distance(rssi[addresses[1]],a,n),2)
        distance[addresses[1]]  = round(rssi_to_distance(rssi[addresses[1]],a,n),2)
        distance[addresses[2]]  = round(rssi_to_distance(rssi[addresses[2]],a,n),2)
        print(str(addresses[0])+" 偵測距離 : "+str(distance[addresses[0]]))
        print(str(addresses[1])+" 偵測距離 : "+str(distance[addresses[1]]))
        print(str(addresses[2])+" 偵測距離 : "+str(distance[addresses[2]]))


while True:
    asyncio.run(get_rssi(addresses))
    asyncio.run(cal_distance())

    #asyncio.run(update_plt(ax))
    #print("------------------------------------------------------------------------------------------------------------------------------")
    time.sleep(1)

