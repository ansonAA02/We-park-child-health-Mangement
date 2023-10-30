import asyncio
import time
from bleak import BleakClient, BleakScanner

addresses = []
rssi = {}
distance = {}


def inputMacAddress():
    while True:
        address = input("Please enter the Mac Address : ")
        if address != "":
            addresses.append(address)
        else:
            print("--------------------------------------------")
            break


async def getRssiValue(): 
    for address in addresses:
        rssi_values =[]
        for i in range(2):
            devices = await BleakScanner.discover()
            for d in devices:
                if address == d.address:
                    rssi_values.append(d.rssi)
                    print(rssi_values)
        rssi[address] = sum(rssi_values) / len(rssi_values)
            
            
async def getDistance():
    a = -60     # 距离1米处的信号衰减
    n = 2.0   # 环境因素因子
    for address in addresses:
        distance[address] = round(10 ** ((a - rssi[address]) / (10 * n)),2)

async def getGap():
    if len(rssi) == len(addresses):
        gap=abs(((rssi[addresses[0]] - rssi[addresses[1]]) - (0)) / (10 * 2)) 
        print(gap)

#main program
inputMacAddress()
while True:
    #rssi 
    asyncio.run(getRssiValue())
    
    for address in addresses:
        print(str(address)+" : "+str(rssi[address]))
    
    
    #distance
    """
    if len(rssi) == len(addresses):
        asyncio.run(getDistance())
        for address in addresses:
            print(str(address)+" : "+str(distance[address]))
    else:
        print("No enough record")
    """

    print("--------------------------------------------")
  
