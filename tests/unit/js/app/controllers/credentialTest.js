describe('CredentialCtrl', function() {
	var ctrl, scope, rootScope;
	beforeEach(module('passmanApp'));
	beforeEach(module('LocalStorageModule'));
	beforeEach(module('mock.credentialsService'));

	beforeEach(inject(function($controller, $rootScope, _CredentialService_, SettingsService) { // inject mocked service
		scope = $rootScope.$new();
		rootScope = $rootScope;
		ctrl = $controller('CredentialCtrl', {
			$scope: scope,
			CredentialService: _CredentialService_,
			SettingService: SettingsService
		});
	}));

	describe('Test events', function() {
		it('[event] selected_tags_updated', function() {
			rootScope.$broadcast('selected_tags_updated', [{text: 'hello'}]);
			expect(scope.selectedtags).toEqual(['hello']);
		});

		it('[event] set_delete_time', function() {
			rootScope.$broadcast('set_delete_time', 1337);
			expect(scope.delete_time).toEqual(1337);
		});

		it('[event] logout', function() {
			rootScope.$broadcast('logout');
			expect(scope.active_vault).toEqual(null);
			expect(scope.credentials).toEqual([]);
		});

		it('[event] close selected credential', function() {
			var _spy = spyOn(rootScope, '$emit');
			scope.closeSelected();
			expect(_spy).toHaveBeenCalled();
			expect(scope.selectedCredential).toEqual(false);
		});
	});

	describe('Main view fields', function() {
		it('uses username, email, and description by default', function() {
			expect(scope.main_view_fields).toEqual(['username', 'email', 'description']);
		});

		it('returns only non-empty, non-secret text custom fields', function() {
			scope.main_view_fields = ['custom_fields'];
			var credential = {
				custom_fields: [
					{ label: 'Text', value: 'visible', field_type: 'text' },
					{ label: 'Secret', value: 'hidden', field_type: 'password', secret: true },
					{ label: 'File', value: { filename: 'secret.txt' }, field_type: 'file' },
					{ label: 'Empty', value: '', field_type: 'text' },
					{ label: 'Legacy', value: 'also visible' },
					{ label: 'Object', value: { unexpected: true }, field_type: 'text' }
				]
			};

			expect(scope.getVisibleCustomFields(credential)).toEqual([
				credential.custom_fields[0],
				credential.custom_fields[4]
			]);
		});

		it('does not return custom fields when they are disabled', function() {
			scope.main_view_fields = ['username'];
			expect(scope.getVisibleCustomFields({ custom_fields: [
				{ label: 'Text', value: 'hidden', field_type: 'text' }
			] })).toEqual([]);
		});
	});
});