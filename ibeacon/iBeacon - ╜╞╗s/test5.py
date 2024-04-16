import asyncio
import bleak

async def read_xyz_values(address):
    async with bleak.BleakClient(address) as client:
        # Get the services and characteristics for the device
        services = await client.get_services()

        # Find the service that contains the x, y, and z characteristics
        for service in services:
            characteristics = await service.get_characteristic()
            for characteristic in characteristics:
                if "x" in characteristic.description.lower():
                    x_char = characteristic
                elif "y" in characteristic.description.lower():
                    y_char = characteristic
                elif "z" in characteristic.description.lower():
                    z_char = characteristic

        # Read the x, y, and z values
        x_value = await x_char.read()
        y_value = await y_char.read()
        z_value = await z_char.read()

        # Print the x, y, and z values
        print("x: ", int.from_bytes(x_value, byteorder='little', signed=True))
        print("y: ", int.from_bytes(y_value, byteorder='little', signed=True))
        print("z: ", int.from_bytes(z_value, byteorder='little', signed=True))

# Call the async function to read the x, y, and z values
address = "52:01:22:12:01:6f"
asyncio.run(read_xyz_values(address))
