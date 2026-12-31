<?php

namespace App\Repositories\Contracts;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Laravel\Socialite\AbstractUser;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Interface AccountRepository.
 */
interface AccountRepository extends BaseRepository
{
    /**
     * @param $input
     *
     * @return mixed
     */
    public function register(array $input);

    /**
     * @param Authenticatable $user
     *
     * @return mixed
     */
    public function login(Authenticatable $user);

    /**
     * @param              $provider
     * @param AbstractUser $data
     *
     * @return User
     */
    public function findOrCreateSocial($provider, AbstractUser $data);

    /**
     * @param \Illuminate\Contracts\Auth\Authenticatable $user
     * @param                                            $name
     *
     * @return bool
     */
    public function hasPermission(User $user, $name);

    /**
     * @param $input
     *
     * @return mixed
     */
    public function update(array $input);

    /**
     * @param $oldPassword
     * @param $newPassword
     *
     * @return mixed
     */
    public function changePassword($oldPassword, $newPassword);

    /**
     * Ganti foto profil user
     *
     * @param UploadedFile $photo
     * @return boolean
     */
    public function changePhoto(UploadedFile $photo);

    /**
     * @return mixed
     */
    public function delete();
}
