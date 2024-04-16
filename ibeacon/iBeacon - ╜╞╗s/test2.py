import matplotlib.pyplot as plt
from matplotlib.animation import FuncAnimation
import numpy as np

# 创建绘图对象
fig, ax = plt.subplots()

# 初始化散点图
x = np.random.randint(0, 10, 10)
y = np.random.randint(0, 10, 10)


scatter = ax.scatter(x, y)

# 定义更新函数
def update(frame):
    # 每秒钟更新一次散点图的位置和颜色
    x = np.random.randint(0, 10, 10)
    y = np.random.randint(0, 10, 10)
    scatter.set_offsets(np.c_[x, y])
    return scatter

# 创建动画对象
anim = FuncAnimation(fig, update, frames=60, interval=1000)

# 显示动画
plt.show()
