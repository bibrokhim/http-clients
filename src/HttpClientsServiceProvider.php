<?php

namespace Bibrokhim\HttpClients;

use Bibrokhim\HttpClients\Clients\ApiGateway\ApiGatewayClient;
use Bibrokhim\HttpClients\Clients\CallService\CallServiceClient;
use Bibrokhim\HttpClients\Clients\CRM\CrmCacheClient;
use Bibrokhim\HttpClients\Clients\CRM\CrmClient;
use Bibrokhim\HttpClients\Clients\CRM\CrmClientInterface;
use Bibrokhim\HttpClients\Clients\Firebase\FirebaseClient;
use Bibrokhim\HttpClients\Clients\Firebase\FirebaseClientInterface;
use Bibrokhim\HttpClients\Clients\Firebase\FirebaseDevClient;
use Bibrokhim\HttpClients\Clients\Helpdesk\HelpdeskClient;
use Bibrokhim\HttpClients\Clients\Media\MediaClient;
use Bibrokhim\HttpClients\Clients\OneC\OneCClient;
use Bibrokhim\HttpClients\Clients\PollwonProducts\PollwonProductsClient;
use Bibrokhim\HttpClients\Clients\PollwonProducts\PollwonProductsClientInterface;
use Bibrokhim\HttpClients\Clients\PollwonSite\PollwonSiteClient;
use Bibrokhim\HttpClients\Clients\Pos\PosClient;
use Bibrokhim\HttpClients\Clients\Products\ProductsCacheClient;
use Bibrokhim\HttpClients\Clients\PollwonProducts\PollwonProductsCacheClient;
use Bibrokhim\HttpClients\Clients\Products\ProductsClient;
use Bibrokhim\HttpClients\Clients\Products\ProductsClientInterface;
use Bibrokhim\HttpClients\Clients\Epamarket\EpamarketClient;
use Bibrokhim\HttpClients\Clients\PsSap\PsSapClient;
use Bibrokhim\HttpClients\Clients\Rating\RatingClient;
use Bibrokhim\HttpClients\Clients\ServiceCRM\ServiceCrmClient;
use Bibrokhim\HttpClients\Clients\SMS\SmsClientInterface;
use Bibrokhim\HttpClients\Clients\SMS\SmsDevClient;
use Bibrokhim\HttpClients\Clients\SMS\SmsGatewayClient;
use Illuminate\Support\ServiceProvider;

class HttpClientsServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/config.php', 'http_clients');

        $this->app->bind(SmsClientInterface::class, fn() =>
            app()->isProduction()
                ? new SmsGatewayClient(config('http_clients.sms.base_url'), config('http_clients.sms.token'))
                : new SmsDevClient(config('http_clients.sms.base_url'), config('http_clients.sms.token'))
        );

        $this->app->bind(FirebaseClientInterface::class, fn() =>
            app()->isProduction()
                ? new FirebaseClient(config('http_clients.firebase.base_url'), config('http_clients.firebase.token'), 'epa-usta')
                : new FirebaseDevClient()
        );

        $this->app->bind(MediaClient::class, function () {
            return new MediaClient(
                config('http_clients.media.base_url'),
                config('http_clients.media.token')
            );
        });

        $this->app->bind(CrmClientInterface::class, function () {
            return config('http_clients.cache')
                ? new CrmCacheClient(config('http_clients.crm.base_url'))
                : new CrmClient(config('http_clients.crm.base_url'));

        });

        $this->app->bind(CrmClient::class, function () {
            return new CrmClient(config('http_clients.crm.base_url'));
        });

        $this->app->bind(HelpdeskClient::class, function () {
            return new HelpdeskClient(
                config('http_clients.helpdesk.base_url'),
            );
        });

        $this->app->bind(ProductsClientInterface::class, function () {
            return config('http_clients.cache')
                ? new ProductsCacheClient(config('http_clients.products.base_url'))
                : new ProductsClient(config('http_clients.products.base_url'));
        });

        $this->app->bind(PollwonProductsClientInterface::class, function () {
            return config('http_clients.cache')
                ? new PollwonProductsCacheClient(config('http_clients.pollwon_products.base_url'))
                : new PollwonProductsClient(config('http_clients.pollwon_products.base_url'));
        });

        $this->app->bind(OneCClient::class, function () {
            return new OneCClient(
                config('http_clients.one_c.base_url'),
            );
        });

        $this->app->bind(ApiGatewayClient::class, function () {
            return new ApiGatewayClient(
                config('http_clients.api_gateway.base_url'),
                config('http_clients.api_gateway.token')
            );
        });

        $this->app->bind(RatingClient::class, function () {
            return new RatingClient(
                config('http_clients.rating.base_url'),
            );
        });

        $this->app->bind(ServiceCrmClient::class, function () {
            return new ServiceCrmClient(
                config('http_clients.service_crm.base_url'),
            );
        });

        $this->app->bind(PsSapClient::class, function () {
            $timeout = config('http_clients.ps_sap.timeout');

            return new PsSapClient(
                config('http_clients.ps_sap.base_url'),
                null,
                is_numeric($timeout) && (int) $timeout > 0 ? (int) $timeout : null,
            );
        });
        $this->app->bind(EpamarketClient::class, function () {
            return new EpamarketClient(
                config('http_clients.epamarket.base_url'),
            );
        });
        $this->app->bind(PosClient::class, function () {
            return new PosClient(
                config('http_clients.pos.base_url'),
            );
        });
        $this->app->bind(CallServiceClient::class, function () {
            $timeout = config('http_clients.call_service.timeout');

            return new CallServiceClient(
                config('http_clients.call_service.base_url'),
                null,
                is_numeric($timeout) && (int) $timeout > 0 ? (int) $timeout : null,
            );
        });
        $this->app->bind(PollwonSiteClient::class, function () {
            return new PollwonSiteClient(
                config('http_clients.pollwon_site.base_url'),
            );
        });
    }

    public function boot()
    {
        //
    }
}