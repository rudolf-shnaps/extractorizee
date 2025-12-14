# Схема

[**<<< Назад**](./README.md)
- [Общее](./schema.md#общее)
- [Секции](./schema.md#секции)
- [template](./schema.md#template)
- [structs](./schema.md#structs)
- [defaults](./schema.md#defaults)
- [patterns](./schema.md#patterns)

Для лучшего понимания материала загрузите и запустите **интерактивное демо**
```
git clone https://github.com/rudolf-shnaps/extractorizee.git
cd ./extractorizee/examples
php -S 127.0.0.1:8000
```

## Общее

Schema это валидный JSON и заполнение строго по правилам JSON

## Секции

Schema разделена на секции
```json
{
	"template": {
	...
	},

	"structs": {
	...
	},
	...
}
```

## template

Это единственная **обязательная** секция. Может быть пустым объектом, если потом ожидается template через ```Builder->setTemplate()```

```json
{
	"template": {
	...
	},
	...
}
```
или пустой
```json
{
	"template": { },
	...
}
```

## structs

Это секция отвечает за добавление новых типов (структур), подробнее смотреть в правиле [type](./rules.md#type)
```json
{
	"template": {
	...
	},

	"structs": {
	...
	},
	...
}
```

## defaults

Это секция отвечает за добавление значений по умолчанию, подробнее смотреть в правиле [default](./rules.md#default)
```json
{
	"template": {
	...
	},

	"defaults": {
	...
	},
	...
}
```

## patterns

Это секция отвечает за добавление проверок по регулярным выражениям, подробнее смотреть в правиле [pattern](./rules.md#pattern)
```json
{
	"template": {
	...
	},

	"patterns": {
	...
	},
	...
}
```