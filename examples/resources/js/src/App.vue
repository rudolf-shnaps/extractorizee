<script>
import {Codemirror} from 'vue-codemirror';
import {json as jsonLang} from '@codemirror/lang-json';

export default {
data()
	{
		return {
			symbol: '_',
			mode: 'json',
			select: 'validate',
			options:
				{
					validate: 'Validate examples',
					extract: 'Extract examples',
					errors: 'Errors example',
					recipes: 'Recipes',
					rules: 'Custom Rules',
					sandbox: 'Sandbox',
				},
			structErrors: false,
			
			json: {},
			array: {},

			extensions: [jsonLang()],
		}
	},
components:
	{
		codemirror: Codemirror,
	},
beforeMount()
	{
		Object.keys(this.options).forEach((k)=>
			{
				this.json[k]=
					{
						schema: '',
						data: '',
						result: '',
						errors: ''
					};
				this.array[k]=
					{
						schema: '',
						data: '',
						result: '',
						errors: ''
					};
			});
		
		this.getStart();
	},
computed:
	{
		schema:
			{
				get() { return this.getValue('schema'); },
				set(v) { this.setValue('schema', v); }
			},
		data:
			{
				get() { return this.getValue('data'); },
				set(v) { this.setValue('data', v); }
			},
		result:
			{
				get() { return this.getValue('result'); },
				set(v) { this.setValue('result', v); }
			},
		errors:
			{
				get() { return this.getValue('errors'); },
				set(v) { this.setValue('errors', v); }
			},
	},
methods:
	{
		clear()
			{
				this[this.mode][this.select]['result'] = '';
				this[this.mode][this.select]['errors'] = '';
			},
		
		getStart()
			{
				$request(
					{
						method: 'post',
						data:
							{
								com: 'start'
							},
						
						doneCallback: (data)=>
							{
								if(data.json !== undefined && data.array !== undefined)
									{
										this.json = data.json;
										this.array = data.array;
									}
							},
						errorCallback: (status, message)=>
							{
								this.clear();
								this[this.mode][this.select]['errors']=message;
							}
					});
			},
		
		getResult()
			{
				this.clear();

				$request(
					{
						method: 'post',
						data:
							{
								com: 'result',
								mode: this.mode,
								symbol: this.symbol,
								select: this.select,
								struct_errors: this.structErrors,
								data:
									{
										schema: this.schema,
										data: this.data
									}
							},
						
						doneCallback: (data)=>
							{
								if(data.result !== undefined) this[data.mode][data.select]['result']=data.result;
								if(data.errors !== undefined) this[data.mode][data.select]['errors']=data.errors;
							},
						errorCallback: (status, message)=>
							{
								this[this.mode][this.select]['errors']=message;
							}
					});
			},
		
		getValue(key)
			{
				return this[this.mode][this.select][key];
			},
		
		setValue(key, value)
			{
				this[this.mode][this.select][key]=value;
			}
	}
}
</script>

<template>
	<div class="settings">
		<div>SYMBOL:&nbsp;&nbsp;&nbsp;<input type="text" v-model="symbol" size="2"></div>
		<div>MODE:&nbsp;&nbsp;&nbsp;json&nbsp;<input class="radio" type="radio" v-model="mode" :value="'json'">&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<input class="radio" type="radio" v-model="mode" :value="'array'">&nbsp;array</div>
		<div>
			SCHEMA:&nbsp;&nbsp;&nbsp;
			<select v-model="select">
				<option v-for="(v, k) in options" :key="k" :value="k">{{ v }}</option>
			</select>
		</div>
		<div>
			STRUCTS ERRORS:&nbsp;&nbsp;&nbsp;no&nbsp;<input class="radio" type="radio" v-model="structErrors" :value="false">&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<input class="radio" type="radio" v-model="structErrors" :value="true">&nbsp;yes
		</div>
	</div>
	<div class="areas">
		<div class="column">
			<div class="area_title">Schema</div>
			<div class="area">
				<codemirror :style="{height: '100%'}" v-model="schema" :extensions="extensions" :tab-size="4" :disabled="false" />
			</div>
			<div class="area_title">Result</div>
			<div class="area">
				<codemirror :style="{height: '100%'}" v-model="result" :extensions="extensions" :tab-size="4" :disabled="true" />
			</div>
		</div>
		<div class="column">
			<div class="area_title">Data</div>
			<div class="area">
				<codemirror :style="{height: '100%'}" v-model="data" :extensions="extensions" :tab-size="4" :disabled="false" />
			</div>
			<div class="area_title">Errors</div>
			<div class="area">
				<codemirror :style="{height: '100%'}" v-model="errors" :tab-size="4" :disabled="true" />
			</div>
		</div>
	</div>
	<div class="sticky_button">
		<a href="javascript:void(0);" class="button" @click="getResult()">Extractorizee</a>
	</div>
</template>