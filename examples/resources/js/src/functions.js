
export function $request(config)
	{
		if(config.method === undefined) config.method = 'get';
		if(config.data === undefined) config.data = {};
		if(typeof(config.doneCallback) !== 'function') config.doneCallback = (data) => {};
		if(typeof(config.errorCallback) !== 'function') config.errorCallback = (status, message) => {};
		
		Axios[config.method]('/api.php', config.data)
			.then((response)=>
				{
					if(response.data !== undefined)
						{
							config.doneCallback(response.data);
						}
				})
			.catch(function(error)
				{
					if(error.response)
						{
							config.errorCallback(error.response.status, error.response.data.message);
						}
					else if(error.request)
						{
							config.errorCallback(0, 'XMLHttpRequest error');
						}
					else
						{
							config.errorCallback(0, 'request config error');
						}
				})
	}