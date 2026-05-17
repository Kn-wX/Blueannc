<?php

namespace Pterodactyl\Http\Controllers\Admin\Extensions\{identifier};

use Illuminate\View\View;
use Illuminate\View\Factory as ViewFactory;
use Pterodactyl\Http\Controllers\Controller;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Pterodactyl\Contracts\Repository\SettingsRepositoryInterface;
use Pterodactyl\Http\Requests\Admin\AdminFormRequest;
use Illuminate\Http\RedirectResponse;

// https://blueprint.zip/docs/?page=documentation/$blueprint
use Pterodactyl\BlueprintFramework\Libraries\ExtensionLibrary\Admin\BlueprintAdminLibrary as BlueprintExtensionLibrary;

class {identifier}ExtensionController extends Controller
{
  public function __construct(
    private ViewFactory $view,
    private BlueprintExtensionLibrary $blueprint,
    private ConfigRepository $config,
    private SettingsRepositoryInterface $settings,
  ) {}
  
  public function index(): View
  {

    // GET DATABASE VALUES
    $user_id = $this->blueprint->dbGet('{identifier}', 'user_id');
    $toggle = $this->blueprint->dbGet('{identifier}', 'enable');
    $api_key = $this->blueprint->dbGet('{identifier}', 'api_key');

        
    // APPLY DEFAULT DATABASE VALUES
    if($user_id == "") { $this->blueprint->dbSet('{identifier}', 'user_id', "usr_test_1234567890"); $user_id = 'usr_test_1234567890'; };
    if($toggle == "") { $this->blueprint->dbSet('{identifier}', 'enable', "true"); $toggle = 'true'; };
    if($api_key == "") { $api_key = ''; };

    return $this->view->make(
      'admin.extensions.{identifier}.index', [
        'user_id' => $user_id,
        'toggle' => $toggle,
        'api_key' => $api_key,

        'root' => "/admin/extensions/{identifier}",
        'blueprint' => $this->blueprint,
      ]
    );
  }
  /**
   * @throws \Pterodactyl\Exceptions\Model\DataValidationException
   * @throws \Pterodactyl\Exceptions\Repository\RecordNotFoundException
   */
  public function update({identifier}SettingsFormRequest $request): RedirectResponse
  {
    foreach ($request->normalize() as $key => $value) {
      $this->settings->set('{identifier}::' . $key, $value);
    }

    return redirect()->route('admin.extensions.{identifier}.index');
  }
}
class {identifier}SettingsFormRequest extends AdminFormRequest
{
  public function rules(): array
  {
    /* 
      Learn more about Laravel input validation:
      https://laravel.com/docs/10.x/validation#available-validation-rules
    */
    return [
      'user_id' => ['regex:/^(team|usr)_[0-9a-f]{32}$/i'],
      'enable' => ['string', 'in:true,false'],
      'api_key' => ['nullable', 'string', 'max:255'],
    ];
  }

  public function attributes(): array
  {
    return [
      'user_id' => 'identifier',
      'enable' => 'Toggle switch',
      'api_key' => 'API Key',
    ];
  }
}
