# My Idle RPG

一个类似 MyKirito 的放置类 RPG 游戏，使用 Laravel 构建。

## 功能特性

- 🎮 角色系统：创建和管理你的角色
- ⚔️ 自动战斗：设置自动战斗目标和等级
- 📊 战斗记录：查看详细的战斗历史和日志
- 📈 等级系统：通过战斗获得经验值并升级
- 💪 属性系统：攻击、防御、生命值等属性
- ⚡ 体力系统：限制战斗频率，每分钟恢复1点体力
- 🎒 装备系统：装备物品提升角色属性（待完善）

## 安装步骤

1. 克隆项目
```bash
git clone <repository-url>
cd my-idle-rpg
```

2. 安装依赖
```bash
composer install
npm install
```

3. 配置环境
```bash
cp .env.example .env
php artisan key:generate
```

4. 配置数据库（编辑 `.env` 文件）
```env
DB_CONNECTION=sqlite
# 或使用 MySQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=my_idle_rpg
# DB_USERNAME=root
# DB_PASSWORD=
```

5. 运行迁移和种子
```bash
php artisan migrate
php artisan db:seed
```

6. 启动开发服务器
```bash
php artisan serve
npm run dev
```

访问 `http://localhost:8000` 开始游戏！

## 游戏玩法

1. **创建角色**：首次登录后创建你的角色
2. **设置自动战斗**：在主页设置自动战斗的目标敌人等级
3. **等待战斗**：系统会自动进行战斗（每5秒检查一次）
4. **查看记录**：在战斗记录页面查看详细的战斗历史
5. **升级成长**：通过战斗获得经验值，提升等级和属性

## 技术栈

- **后端**：Laravel 12
- **前端**：Blade 模板 + Tailwind CSS
- **数据库**：SQLite（默认）或 MySQL

## 项目结构

- `app/Models/` - 数据模型（Character, Battle, Enemy, Item等）
- `app/Services/` - 游戏逻辑服务（BattleService, CharacterService）
- `app/Http/Controllers/` - 控制器
- `database/migrations/` - 数据库迁移
- `database/seeders/` - 数据种子
- `resources/views/` - 视图模板

## 待完善功能

- [ ] 装备系统完整实现
- [ ] 排行榜系统
- [ ] 更多敌人类型
- [ ] 技能系统
- [ ] 任务系统
- [ ] 成就系统
