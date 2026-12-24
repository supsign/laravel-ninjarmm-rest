<?php

namespace Supsign\Laravel;

use Supsign\Laravel\BaseApi;

class NinjaRMM extends BaseApi
{
    protected ?string $requestEncoding = 'x-www-form-urlencoded';

    public function __construct()
    {
        $this->authUrl = env('NINJA_REST_AUTH_URL');
        $this->baseUrl = env('NINJA_REST_URL');
        $this->clientId = env('NINJA_REST_CLIENT_ID');
        $this->clientSecret = env('NINJA_REST_CLIENT_SECRET');
    }

    /**
     * Alle Aktivitaeten zu den Filtern der API (class, after, before, user,
     * type, ...). Eine Seite enthaelt hoechstens pageSize Eintraege, oft
     * weniger, obwohl aeltere folgen. Deshalb wird mit olderThan ab der
     * kleinsten ID weitergeblaettert, bis eine Seite leer bleibt.
     * lastActivityId der Antwort ist die neueste Aktivitaet ueberhaupt und
     * taugt nicht als Cursor.
     */
    public function getActivities(array $filters = []): array
    {
        $activities = [];
        $filters['pageSize'] ??= 1000;

        while ($page = $this->makeCall('activities', $filters)->activities) {
            $activities = array_merge($activities, $page);
            $filters['olderThan'] = min(array_column($page, 'id'));
        }

        return $activities;
    }

    public function getDeviceCustomFields(): array
    {
        return $this->makeCall('device-custom-fields');
    }

    public function getDevices(): array
    {
        return $this->makeCall('devices');
    }

    public function getDevicesDetailed(): array
    {
        return $this->makeCall('devices-detailed');
    }

    public function getOrganizations(): array
    {
        return $this->makeCall('organizations');
    }

    public function getPolicies(): array
    {
        return $this->makeCall('policies');
    }

    public function getRoles(): array
    {
        return $this->makeCall('roles');
    }

    public function getUsers(): array
    {
        return $this->makeCall('users');
    }

    public function searchDevices(string $query): array
    {
        return $this->makeCall('devices/search', ['q' => $query])->devices;
    }

    protected function fetchBearerToken(array $requestData = ['scope' => 'control management monitoring'], string $requestMethod = 'post'): self
    {
        return parent::fetchBearerToken($requestData, $requestMethod);
    }
}