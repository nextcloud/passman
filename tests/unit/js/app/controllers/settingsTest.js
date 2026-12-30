describe('SettingsCtrl', function() {
	var ctrl, scope, rootScope;
	beforeEach(module('passmanApp'));
	beforeEach(module('LocalStorageModule'));
	beforeEach(module('mock.credentialsService'));

	beforeEach(inject(function($controller, $rootScope, _CredentialService_, SettingsService) { // inject mocked service
		scope = $rootScope.$new();
		rootScope = $rootScope;
		ctrl = $controller('SettingsCtrl', {
			$scope: scope,
			CredentialService: _CredentialService_,
			SettingService: SettingsService
		});
	}));

	describe('Main view field settings', function() {
		it('selects username, email, and description by default', function() {
			var selected = scope.main_view_field_options.filter(function(option) {
				return option.selected;
			}).map(function(option) {
				return option.id;
			});

			expect(selected).toEqual(['username', 'email', 'description']);
			expect(scope.vault_settings.main_view_fields).toEqual(selected);
		});

		it('updates the saved field list when an option changes', function() {
			scope.main_view_field_options[3].selected = true;
			scope.updateMainViewFields();

			expect(scope.vault_settings.main_view_fields).toContain('url');
		});
	});
});