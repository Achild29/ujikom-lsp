<div>
    <flux:card class="mb-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-primary-100 dark:bg-primary-900/30 rounded-lg">
                    <flux:icon.user-group class="text-primary-600" variant="solid" />
                </div>
                <div>
                    <flux:heading size="xl" class="mb-1">Tambah Siswa</flux:heading>
                    <flux:subheading> Form untuk menambahkan data siswa</flux:subheading>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <div class="text-right hidden sm:block">
                    <flux:button icon="arrow-left" variant="primary" wire:click="back">Back</flux:button>
                </div>
            </div>
        </div>
    </flux:card>
    <flux:card>
        <!-- Form untuk menambahkan data siswa -->
        <form wire:submit="save" class="space-y-6">

            <flux:input wire:model="name" label="Full Name" icon="user" badge="Required"
                placeholder="{{ $faker->firstName . ' ' . $faker->lastName}}" />

            <flux:input wire:model="nisn" label="NISN" badge="Required" icon="identification" type="number"
                placeholder="{{ $faker->unique()->numerify('##########') }}" />

            <flux:input wire:model="nis" label="NIS" badge="Required" icon="identification" type="number"
                placeholder="{{ $faker->unique()->numerify('########') }}" />
            <flux:select wire:model="kelas_name" label="Kelas" badge="Required" icon="academic-cap">
                <flux:select.option value="">Pilih Kelas</flux:select.option>
                @foreach ($this->kelas as $item)
                    <flux:select.option value="{{ $item->id }}">{{ $item->nama_kelas }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:textarea wire:model="alamat" label="Alamat" badge="Required" icon="home"
                placeholder="{{ $faker->address }}" />
            <flux:input wire:model="no_telp" label="No Telepon" badge="Required" icon="phone" type="number"
                placeholder="{{ $faker->unique()->numerify('08##########') }}" />
            <flux:input wire:model="spp" label="Tagihan Spp" badge="Required" icon="calculator" type="number"
                placeholder="{{ $faker->unique()->randomNumber(6) }}" />
            <flux:button type="submit" variant="primary" class="w-full">Simpan</flux:button>
        </form>
    </flux:card>
</div>